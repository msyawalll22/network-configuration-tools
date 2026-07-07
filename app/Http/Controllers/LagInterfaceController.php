<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LinkAggregation;
use App\Models\InterfaceModel;
use App\Models\LagInterface;
use Illuminate\Support\Facades\DB;

class LagInterfaceController extends Controller
{
    public function edit($id)
    {
        $lag = LinkAggregation::findOrFail($id);

        // Get all interfaces for the switch with their VLAN assignments
        $allInterfaces = InterfaceModel::with('vlans')
            ->where('switch_id', $lag->switch_id)
            ->orderBy('port_name')
            ->get();

        $interfaceIds = $allInterfaces->pluck('id');

        // Get all interface assignments on this switch
        $interfaceAssignments = LagInterface::whereIn('interface_id', $interfaceIds)->get();

        $assignmentMap = [];
        foreach ($interfaceAssignments as $assignment) {
            $assignmentMap[$assignment->interface_id] = $assignment->lag_id;
        }

        $interfaces = $allInterfaces->map(function ($interface) use ($assignmentMap, $lag) {
            $status = null;
            $hasVlans = $interface->vlans->isNotEmpty();
            $currentLagAssignment = $assignmentMap[$interface->id] ?? null;

            if ($currentLagAssignment) {
                if ($currentLagAssignment == $lag->id) {
                    $status = 'assigned';
                } else {
                    $status = 'in_use';
                }
            }

            return [
                'id' => $interface->id,
                'port_name' => $interface->port_name,
                'status' => $status,
                'has_vlans' => $hasVlans,
                'vlan_count' => $interface->vlans->count(),
                'current_lag_id' => $currentLagAssignment,
            ];
        });

        return response()->json([
            'lag' => [
                'id' => $lag->id,
                'name' => $lag->name,
                'switch_id' => $lag->switch_id,
            ],
            'interfaces' => $interfaces,
        ]);
    }

    public function update(Request $request, $id)
    {
        $lag = LinkAggregation::findOrFail($id);

        $interfaceIds = $request->input('interface_ids');

        if (is_string($interfaceIds)) {
            $interfaceIds = array_filter(explode(',', $interfaceIds));
        } elseif (!is_array($interfaceIds)) {
            $interfaceIds = [];
        }

        // Validate interfaces before assignment
        $invalidInterfaces = [];
        $interfaces = InterfaceModel::with('vlans')
            ->whereIn('id', $interfaceIds)
            ->get();

        foreach ($interfaces as $interface) {
            if ($interface->vlans->isNotEmpty()) {
                $invalidInterfaces[] = [
                    'id' => $interface->id,
                    'port_name' => $interface->port_name,
                    'vlan_count' => $interface->vlans->count()
                ];
            }
        }

        if (!empty($invalidInterfaces)) {
            return response()->json([
                'success' => false,
                'message' => 'Some interfaces have VLAN assignments and cannot be added to LAG',
                'invalid_interfaces' => $invalidInterfaces
            ], 422);
        }

        DB::beginTransaction();

        try {
            // First remove any existing assignments to this LAG
            LagInterface::where('lag_id', $lag->id)->delete();

            // Assign new interfaces
            foreach ($interfaceIds as $interfaceId) {
                // Double-check interface doesn't have VLANs
                $interface = InterfaceModel::with('vlans')->find($interfaceId);
                if ($interface && $interface->vlans->isEmpty()) {
                    LagInterface::updateOrCreate(
                        ['interface_id' => $interfaceId],
                        ['lag_id' => $lag->id]
                    );

                    // Update the interface to reflect LAG membership
                    $interface->update([
                        'lag_id' => $lag->id,
                        'port_type' => 'trunk' // LAG interfaces are typically trunks
                    ]);
                }
            }

            DB::commit();

            // ✅ If request is AJAX, return JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'LAG interfaces updated successfully.',
                    'lag_id' => $lag->id
                ]);
            }

            // ✅ Otherwise, return back with a session flash message
            return redirect()->back()->with('success', 'LAG interfaces updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update LAG interfaces: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to update LAG interfaces.');
        }
    }

    public function removeFromLag(Request $request, $interfaceId)
    {
        $interface = InterfaceModel::findOrFail($interfaceId);

        DB::beginTransaction();

        try {
            // Remove from LAG
            LagInterface::where('interface_id', $interfaceId)->delete();

            // Update interface record
            $interface->update([
                'lag_id' => null,
                'port_type' => 'access' // Reset to default port type
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Interface removed from LAG successfully.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to remove interface from LAG: ' . $e->getMessage()
            ], 500);
        }
    }
}
