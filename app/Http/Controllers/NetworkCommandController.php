<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\NetworkSwitch;
use App\Models\SwitchInterface;
use App\Models\InterfaceModel;
use App\Models\LinkAggregation;
use App\Models\LagInterface;
use App\Models\SwitchModel;
use App\Models\DevicePort;
use App\Models\Vlan;
use App\Models\SwitchVlan;

class NetworkCommandController extends Controller
{
    public function showSwitches(Project $project)
    {
        $project->load('switches');
        return view('networkcommand', ['project' => $project]);
    }

    public function generateSwitchCommands(NetworkSwitch $switch)
    {
        $switch->load([
            'vlans',
            'interfaces.vlans',
            'lags',
            'lagInterfaces.interface',
            'lagInterfaces.lag',
        ]);

        $commands = $this->generateSwitchCommandText($switch);
        return response()->json(['commands' => $commands]);
    }

    private function cliExit($vendor)
    {
        return in_array($vendor, ['huawei', 'h3c']) ? 'quit' : 'exit';
    }

    private function generateSwitchCommandText(NetworkSwitch $switch)
    {
        $output = [];
        $vendor = strtolower(trim($switch->vendor));
        $lagInterfaceIds = $switch->lagInterfaces->pluck('interface_id')->toArray();

        // --- VLAN configuration ---
        foreach ($switch->vlans as $vlan) {
            if ((int)$vlan->vlan_id === 1) continue; // Skip default VLAN 1

            switch ($vendor) {
                case 'huawei':
                case 'h3c':
                    $output[] = "vlan {$vlan->vlan_id}";
                    $output[] = "description {$vlan->name}";
                    break;
                case 'cisco':
                    $output[] = "vlan {$vlan->vlan_id}";
                    $output[] = " name {$vlan->name}";
                    break;
                default:
                    $output[] = "# Unsupported vendor '{$switch->vendor}' for VLAN config";
                    continue 2;
            }

            $output[] = $this->cliExit($vendor);
            $output[] = "!";
        }

        // --- SVI / VLAN interface ---
        foreach ($switch->vlans as $vlan) {
            if ((int)$vlan->vlan_id === 1) continue;

            $switchVlan = SwitchVlan::where('switch_id', $switch->id)
                ->where('vlan_id', $vlan->id)
                ->first();

            if (!$switchVlan || !$switchVlan->primary_ip) continue;

            switch ($vendor) {
                case 'huawei':
                case 'h3c':
                    $output[] = "interface Vlan-interface {$vlan->vlan_id}";
                    $output[] = "description {$vlan->name}";
                    $output[] = "ip address {$switchVlan->primary_ip} 255.255.255.0";
                    $output[] = "undo shutdown";
                    break;
                case 'cisco':
                    $output[] = "interface Vlan{$vlan->vlan_id}";
                    $output[] = " description {$vlan->name}";
                    $output[] = " ip address {$switchVlan->primary_ip} 255.255.255.0";
                    $output[] = " no shutdown";
                    break;
            }

            $output[] = $this->cliExit($vendor);
            $output[] = "!";
        }

        // --- Physical interfaces ---
        foreach ($switch->interfaces as $iface) {
            if (in_array($iface->id, $lagInterfaceIds) || !$iface->port_name) continue;

            $output[] = "interface {$iface->port_name}";

            $type = strtolower($iface->port_type ?? 'access');
            $vlanId = optional($iface->vlans->first())->vlan_id;

            switch ($vendor) {
                case 'huawei':
                case 'h3c':
                    $output[] = "port link-mode bridge";
                    $output[] = "port link-type {$type}";
                    if ($type === 'access' && $vlanId && (int)$vlanId !== 1) {
                        $output[] = "port access vlan {$vlanId}";
                    } elseif ($type === 'trunk') {
                        $output[] = "port trunk allow-pass vlan all";
                    }
                    break;

                case 'cisco':
                    if ($type === 'access') {
                        $output[] = " switchport mode access";
                        if ($vlanId && (int)$vlanId !== 1) {
                            $output[] = " switchport access vlan {$vlanId}";
                        }
                    } elseif ($type === 'trunk') {
                        $output[] = " switchport mode trunk";
                        $output[] = " switchport trunk allowed vlan all";
                    }
                    break;
            }

            $description = trim($iface->description ?? '') ?: "Port {$iface->port_name}";
            $output[] = " description {$description}";
            $output[] = $iface->is_shutdown
                ? ($vendor === 'cisco' ? " shutdown" : "shutdown")
                : ($vendor === 'cisco' ? " no shutdown" : "undo shutdown");

            $output[] = $this->cliExit($vendor);
            $output[] = "!";
        }

        // --- LAG creation ---
        foreach ($switch->lags as $lag) {
            $lagNum = preg_match('/\d+/', $lag->name, $matches) ? $matches[0] : $lag->id;

            switch ($vendor) {
                case 'huawei':
                case 'h3c':
                    $output[] = "interface Bridge-Aggregation {$lagNum}";
                    $output[] = "link-aggregation mode {$lag->type}";
                    $output[] = "description To Core Switch";
                    $output[] = "undo shutdown";
                    break;
                case 'cisco':
                    $output[] = "interface Port-channel{$lagNum}";
                    $output[] = " description To Core Switch";
                    $output[] = " switchport mode trunk";
                    $output[] = " switchport trunk allowed vlan all";
                    $output[] = " no shutdown";
                    break;
            }

            $output[] = $this->cliExit($vendor);
            $output[] = "!";
        }

        // --- Assign interfaces to LAGs ---
        foreach ($switch->lagInterfaces as $lagInterface) {
            $iface = $lagInterface->interface;
            $lag = $lagInterface->lag;

            if (!$iface || !$lag || !$iface->port_name) continue;

            $lagNum = preg_match('/\d+/', $lag->name, $matches) ? $matches[0] : $lag->id;

            $output[] = "interface {$iface->port_name}";

            switch ($vendor) {
                case 'huawei':
                case 'h3c':
                    $output[] = "port link-aggregation group {$lagNum}";
                    break;
                case 'cisco':
                    $output[] = " channel-group {$lagNum} mode active";
                    break;
            }

            $description = trim($iface->description ?? '') ?: "Port {$iface->port_name}";
            $output[] = " description {$description}";
            $output[] = $iface->is_shutdown
                ? ($vendor === 'cisco' ? " shutdown" : "shutdown")
                : ($vendor === 'cisco' ? " no shutdown" : "undo shutdown");

            $output[] = $this->cliExit($vendor);
            $output[] = "!";
        }

        return implode("\n", $output);
    }
}
