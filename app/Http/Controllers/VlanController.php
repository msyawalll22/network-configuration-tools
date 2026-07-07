<?php

namespace App\Http\Controllers;

use App\Models\Vlan;
use Illuminate\Http\Request;

class VlanController extends Controller
{
    /**
     * Display a listing of the VLANs.
     */
    public function index()
    {
        $vlans = Vlan::orderBy('vlan_id')->paginate(10); // Changed to paginate
        return view('vlan', compact('vlans'));
    }

    /**
     * Store a newly created VLAN in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'vlan_id' => 'required|numeric|unique:vlans,vlan_id',
            'name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'membership' => 'required|in:static,dynamic',
        ]);

        Vlan::create($validated);

        return redirect()->back()->with('success', 'VLAN added successfully.');
    }

    /**
     * Update the specified VLAN in storage.
     */
    public function update(Request $request, Vlan $vlan)
    {
        $validated = $request->validate([
            'vlan_id' => 'required|numeric|unique:vlans,vlan_id,' . $vlan->id,
            'name' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'membership' => 'required|in:static,dynamic',
        ]);

        $vlan->update($validated);

        return redirect()->back()->with('success', 'VLAN updated successfully.');
    }

    /**
     * Remove the specified VLAN from storage.
     */
    public function destroy(Vlan $vlan)
    {
        $vlan->delete();

        return redirect()->back()->with('success', 'VLAN deleted successfully.');
    }
}