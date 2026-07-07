<?php

namespace App\Http\Controllers;

use App\Models\SwitchInterface;
use App\Models\NetworkSwitch;
use App\Models\Project;
use App\Models\SwitchVlan;
use App\Models\Vlan;
use App\Models\LagInterface;
use Illuminate\Http\Request;

class SwitchInterfaceController extends Controller
{
    public function index(Project $project, NetworkSwitch $switch)
    {
        if ($switch->project_id !== $project->id) {
            abort(404);
        }

        $interfaces = $switch->interfaces()->with('vlans')->get();

        // ✅ Load VLANs associated with this switch
        $switchVlanIds = SwitchVlan::where('switch_id', $switch->id)->pluck('vlan_id');
        $vlans = Vlan::whereIn('id', $switchVlanIds)->get();

        // ✅ Get list of interface IDs used in LAG
        $usedInterfaceIds = LagInterface::pluck('interface_id')->toArray();

        return view('interfaces', compact('project', 'switch', 'interfaces', 'vlans', 'usedInterfaceIds'));
    }

    public function store(Request $request, Project $project, NetworkSwitch $switch)
    {
        if ($switch->project_id !== $project->id) {
            abort(404);
        }

        $validated = $request->validate([
            'port_number' => 'required|numeric',
            'port_name' => 'nullable|string|max:50',
            'port_type' => 'nullable|in:access,trunk,uplink,hybrid',
            'speed' => 'required|in:,10Mbps,100Mbps,1Gbps,10Gbps,40Gbps,100Gbps,others',
            'description' => 'nullable|string|max:255',
            'trunk_allowed_vlans' => 'nullable|string|max:255',
            'is_shutdown' => 'nullable|boolean',
        ]);

        $validated['switch_id'] = $switch->id;
        $validated['is_shutdown'] = $request->has('is_shutdown');
        $validated['trunk_allowed_vlans'] = $validated['trunk_allowed_vlans'] ?? '';

        // Set port_type to null if empty
        if (empty($validated['port_type'])) {
            $validated['port_type'] = null;
        }

        SwitchInterface::create($validated);

        return redirect()->route('projects.switches.interfaces.index', [$project->id, $switch->id])
                         ->with('success', 'Interface added successfully.');
    }

    public function update(Request $request, Project $project, NetworkSwitch $switch, $interfaceId)
    {
        if ($switch->project_id !== $project->id) {
            abort(404);
        }

        $interface = SwitchInterface::where('id', $interfaceId)
            ->where('switch_id', $switch->id)
            ->firstOrFail();

        $validated = $request->validate([
            'port_number' => 'required|numeric',
            'port_name' => 'nullable|string|max:50',
            'port_type' => 'nullable|in:access,trunk,uplink,hybrid',
            'speed' => 'required|in:,10Mbps,100Mbps,1Gbps,10Gbps,40Gbps,100Gbps,others',
            'description' => 'nullable|string|max:255',
            'trunk_allowed_vlans' => 'nullable|string|max:255',
            'is_shutdown' => 'nullable|boolean',
        ]);

        $validated['is_shutdown'] = $request->has('is_shutdown');
        $validated['trunk_allowed_vlans'] = $validated['trunk_allowed_vlans'] ?? '';

        // Set port_type to null if empty
        if (empty($validated['port_type'])) {
            $validated['port_type'] = null;
        }

        $interface->update($validated);

        return redirect()->route('projects.switches.interfaces.index', [$project->id, $switch->id])
                         ->with('success', 'Interface updated successfully.');
    }

    public function destroy(Project $project, NetworkSwitch $switch, SwitchInterface $interface)
    {
        if ($switch->project_id !== $project->id || $interface->switch_id !== $switch->id) {
            abort(404);
        }

        $interface->delete();

        return redirect()->route('projects.switches.interfaces.index', [$project->id, $switch->id])
                         ->with('success', 'Interface deleted successfully.');
    }
}