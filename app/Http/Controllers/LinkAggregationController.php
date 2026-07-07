<?php

namespace App\Http\Controllers;

use App\Models\LinkAggregation;
use App\Models\NetworkSwitch;
use App\Models\LagInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LinkAggregationController extends Controller
{
    public function index()
    {
        $linkAggregations = LinkAggregation::with(['switch', 'interfaces'])->paginate(10);
        $switches = NetworkSwitch::with('interfaces')->get();

        // Get all interfaces used in VLANs
        $usedVlanInterfaces = DB::table('interface_vlan')
            ->select('interface_id')
            ->distinct()
            ->pluck('interface_id')
            ->toArray();

        // Get all interfaces used in LAGs
        $lagInterfaces = LagInterface::pluck('interface_id')->toArray();

        // Merge both used sets
        $allUsedInterfaces = array_unique(array_merge($usedVlanInterfaces, $lagInterfaces));

        return view('linkaggregations', compact(
            'linkAggregations',
            'switches',
            'allUsedInterfaces'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'switch_id' => 'required|exists:switches,id',
            'name' => 'required|string|max:255|unique:lag,name', // ✅ fixed table name
            'type' => 'required|string|in:lacp,static',
            'interfaces' => 'sometimes|array',
            'interfaces.*' => [
                'required',
                'exists:interfaces,id',
                function ($attribute, $value, $fail) {
                    $usedInVlan = DB::table('interface_vlan')
                        ->where('interface_id', $value)
                        ->exists();

                    $usedInLag = LagInterface::where('interface_id', $value)
                        ->exists();

                    if ($usedInVlan || $usedInLag) {
                        $fail("The interface ID $value is already in use (either in a VLAN or another LAG).");
                    }
                }
            ]
        ]);

        $lag = LinkAggregation::create($request->only(['switch_id', 'name', 'type']));

        if ($request->has('interfaces')) {
            $interfaceData = array_map(fn($id) => [
                'lag_id' => $lag->id,
                'interface_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ], $request->interfaces);

            DB::table('lag_interfaces')->insert($interfaceData);
        }

        return redirect()->route('link_aggregations.index')
            ->with('success', 'Link Aggregation created successfully.');
    }

    public function update(Request $request, LinkAggregation $linkAggregation)
    {
        $request->validate([
            'switch_id' => 'required|exists:switches,id',
            'name' => 'required|string|max:255|unique:lag,name,' . $linkAggregation->id, // ✅ fixed table name
            'type' => 'required|string|in:lacp,static',
            'interfaces' => 'sometimes|array',
            'interfaces.*' => [
                'required',
                'exists:interfaces,id',
                function ($attribute, $value, $fail) use ($linkAggregation) {
                    if ($linkAggregation->interfaces->contains('interface_id', $value)) {
                        return;
                    }

                    $usedInVlan = DB::table('interface_vlan')
                        ->where('interface_id', $value)
                        ->exists();

                    $usedInLag = LagInterface::where('interface_id', $value)
                        ->where('lag_id', '!=', $linkAggregation->id)
                        ->exists();

                    if ($usedInVlan || $usedInLag) {
                        $fail("The interface ID $value is already in use (either in a VLAN or another LAG).");
                    }
                }
            ]
        ]);

        $linkAggregation->update($request->only(['switch_id', 'name', 'type']));

        if ($request->has('interfaces')) {
            $current = $linkAggregation->interfaces->pluck('interface_id')->toArray();
            $new = $request->interfaces;

            $toRemove = array_diff($current, $new);
            if (!empty($toRemove)) {
                LagInterface::where('lag_id', $linkAggregation->id)
                    ->whereIn('interface_id', $toRemove)
                    ->delete();
            }

            $toAdd = array_diff($new, $current);
            $interfaceData = array_map(fn($id) => [
                'lag_id' => $linkAggregation->id,
                'interface_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ], $toAdd);

            DB::table('lag_interfaces')->insert($interfaceData);
        }

        return redirect()->route('link_aggregations.index')
            ->with('success', 'Link Aggregation updated successfully.');
    }

    public function destroy(LinkAggregation $linkAggregation)
    {
        DB::transaction(function () use ($linkAggregation) {
            LagInterface::where('lag_id', $linkAggregation->id)->delete();
            $linkAggregation->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Link Aggregation deleted successfully.',
            'redirect' => route('link_aggregations.index')
        ]);
    }
}
