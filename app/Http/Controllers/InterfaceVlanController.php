<?php

namespace App\Http\Controllers;

use App\Models\InterfaceModel;
use App\Models\SwitchModel;
use App\Models\Vlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InterfaceVlanController extends Controller
{
    public function index($projectId, $switchId)
    {
        $switch = SwitchModel::with('project')->findOrFail($switchId);

        // Verify the switch belongs to the project
        if ($switch->project_id != $projectId) {
            abort(404);
        }

        // Load all interfaces with their VLANs and LAG relationships
        $interfaces = InterfaceModel::with(['vlans', 'lagInterface'])
            ->where('switch_id', $switchId)
            ->orderBy('port_number')
            ->get();

        // Get interface IDs that are LAG members
        $usedInterfaceIds = DB::table('lag_interfaces')
            ->whereIn('interface_id', $interfaces->pluck('id'))
            ->pluck('interface_id')
            ->toArray();

        // Load VLANs available for this switch
        $vlans = Vlan::whereHas('switchVlans', function($query) use ($switchId) {
            $query->where('switch_id', $switchId);
        })->get();

        return view('interfaces', compact('switch', 'interfaces', 'vlans', 'usedInterfaceIds'));
    }

    public function edit(InterfaceModel $interface)
    {
        $interface->load(['vlans', 'lagInterface']);
        $switchId = $interface->switch_id;

        $vlans = Vlan::whereHas('switchVlans', function($query) use ($switchId) {
            $query->where('switch_id', $switchId);
        })->get();

        return response()->json([
            'interface' => $interface,
            'vlans' => $vlans,
            'assignedVlanIds' => $interface->vlans->pluck('id')->toArray(),
            'isLagMember' => !is_null($interface->lag_id),
            'lagDetails' => $interface->lagInterface ? [
                'id' => $interface->lagInterface->id,
                'name' => $interface->lagInterface->port_name
            ] : null
        ]);
    }

    public function update(Request $request, InterfaceModel $interface)
    {
        // Check if interface is a LAG member
        if ($interface->lag_id) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot modify VLAN assignments for LAG members. Configure VLANs on the LAG interface instead.'
            ], 422);
        }

        $validated = $request->validate([
            'vlans' => 'sometimes|array',
            'vlans.*' => 'exists:vlans,id',
        ]);

        DB::beginTransaction();
        try {
            $interface->vlans()->sync($validated['vlans']);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'VLAN assignments updated successfully',
                'assignedVlans' => $interface->fresh()->vlans
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update VLAN assignments: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateInterface(Request $request, $projectId, $switchId, $interfaceId)
{
    $interface = InterfaceModel::with('vlans')
        ->where('switch_id', $switchId)
        ->findOrFail($interfaceId);

    $this->verifyInterfaceContext($interface, $projectId);

    // Validate LAG-related changes
    if ($request->has('lag_id')) {  // Fixed: Added closing parenthesis
        if ($interface->vlans->isNotEmpty()) {
            return back()->with('error', 'Cannot add to LAG - interface has VLAN assignments. Remove VLANs first.');
        }
        if ($interface->lag_id && !$request->has('remove_from_lag')) {
            return back()->with('error', 'Cannot modify LAG members directly. Edit the LAG interface instead.');
        }
    }

    $validated = $request->validate([
        'port_number' => 'required|numeric',
        'port_name' => 'nullable|string|max:50',
        'port_type' => 'required|in:access,trunk,uplink,hybrid',
        'speed' => 'required|in:10Mbps,100Mbps,1Gbps,10Gbps,40Gbps,100Gbps,others',
        'description' => 'nullable|string|max:255',
        'trunk_allowed_vlans' => 'nullable|string|max:255',
        'is_shutdown' => 'boolean',
        'remove_from_lag' => 'sometimes|boolean',
        'lag_id' => 'nullable|exists:interfaces,id,switch_id,'.$switchId
    ]);

    if ($request->boolean('remove_from_lag')) {
        $validated['lag_id'] = null;
    }

    $interface->update($validated);

    return redirect()
        ->route('projects.switches.interfaces.index', [$projectId, $switchId])
        ->with('success', 'Interface updated successfully');
}

    public function getVlans($projectId, $switchId)
    {
        $switch = SwitchModel::where('project_id', $projectId)
            ->findOrFail($switchId);

        $vlans = Vlan::whereHas('switchVlans', function($query) use ($switchId) {
            $query->where('switch_id', $switchId);
        })->get(['id', 'vlan_id', 'name']);

        return response()->json($vlans);
    }

    protected function verifyInterfaceContext(InterfaceModel $interface, $projectId)
    {
        if (!$projectId) {
            abort(400, 'Project context not available');
        }

        $switch = SwitchModel::where('id', $interface->switch_id)
            ->where('project_id', $projectId)
            ->first();

        if (!$switch) {
            abort(404, 'Interface not found in current project context');
        }
    }
}