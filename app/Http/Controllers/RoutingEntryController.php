<?php

namespace App\Http\Controllers;

use App\Models\RoutingEntry;
use App\Models\NetworkSwitch;
use Illuminate\Http\Request;

class RoutingEntryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $entries = RoutingEntry::with('networkSwitch:id,hostname')->paginate(10); // Eager load only id and hostname
        $switches = NetworkSwitch::select('id', 'hostname')->get(); // Get only id and hostname

        return view('routingentries', compact('entries', 'switches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'switch_id' => 'required|exists:switches,id',
            'destination' => 'required|string|max:255',
            'next_hop' => 'required|string|max:255',
        ]);

        RoutingEntry::create($validated);

        return redirect()->route('routing-entries.index')
                         ->with('success', 'Routing entry created successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RoutingEntry $routingEntry)
    {
        $validated = $request->validate([
            'switch_id' => 'required|exists:switches,id',
            'destination' => 'required|string|max:255',
            'next_hop' => 'required|string|max:255',
        ]);

        $routingEntry->update($validated);

        return redirect()->route('routing-entries.index')
                         ->with('success', 'Routing entry updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RoutingEntry $routingEntry)
    {
        $routingEntry->delete();

        return redirect()->route('routing-entries.index')
                         ->with('success', 'Routing entry deleted successfully.');
    }
}