<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NetworkSwitch;
use App\Models\Vlan;

class SwitchVlanController extends Controller
{
    // Show assigned VLANs and all available VLANs (Blade or JSON)
    public function index($switchId)
    {
        $switch = NetworkSwitch::with(['vlans' => function($query) {
            $query->select('vlans.id', 'vlans.name', 'switch_vlan.primary_ip');
        }])->findOrFail($switchId);

        $assignedVlans = $switch->vlans->map(function ($vlan) {
            return [
                'id' => $vlan->id,
                'name' => $vlan->name,
                'primary_ip' => $vlan->pivot->primary_ip
            ];
        });

        $allVlans = Vlan::select('id', 'name')->get();

        if (request()->expectsJson()) {
            return response()->json([
                'assignedVlans' => $assignedVlans,
                'allVlans' => $allVlans
            ]);
        }

        return view('switchvlan', compact('switch', 'allVlans'));
    }

    // Attach a VLAN to the switch
    public function store(Request $request, $switchId)
    {
        $validated = $request->validate([
            'vlan_id' => 'required|exists:vlans,id',
            'primary_ip' => 'nullable|ip'
        ]);

        $switch = NetworkSwitch::findOrFail($switchId);

        $alreadyAssigned = $switch->vlans()
            ->where('switch_vlan.vlan_id', $validated['vlan_id'])
            ->exists();

        if ($alreadyAssigned) {
            return $request->expectsJson()
                ? response()->json([
                    'success' => false,
                    'message' => 'This VLAN is already assigned to the switch.'
                ])
                : redirect()->back()->with('error', 'This VLAN is already assigned.');
        }

        $switch->vlans()->attach($validated['vlan_id'], [
            'primary_ip' => $validated['primary_ip']
        ]);

        return $request->expectsJson()
            ? response()->json([
                'success' => true,
                'message' => 'VLAN assigned successfully.'
            ])
            : redirect()->back()->with('success', 'VLAN assigned to switch.');
    }

    // Update the primary IP for an assigned VLAN
    public function update(Request $request, $switchId, $vlanId)
    {
        $validated = $request->validate([
            'primary_ip' => 'nullable|ip'
        ]);

        $switch = NetworkSwitch::findOrFail($switchId);

        $switch->vlans()->updateExistingPivot($vlanId, [
            'primary_ip' => $validated['primary_ip']
        ]);

        return $request->expectsJson()
            ? response()->json([
                'success' => true,
                'message' => 'Primary IP updated.'
            ])
            : redirect()->back()->with('success', 'Primary IP updated.');
    }

    // Detach a VLAN from the switch
    public function destroy($switchId, $vlanId)
    {
        $switch = NetworkSwitch::findOrFail($switchId);
        $switch->vlans()->detach($vlanId);

        return request()->expectsJson()
            ? response()->json(['success' => true, 'message' => 'VLAN removed.'])
            : redirect()->back()->with('success', 'VLAN detached from switch.');
    }
}
