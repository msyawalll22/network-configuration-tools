<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    public function index()
    {
        // Get the authenticated user's role
        $userRole = Auth::check() ? Auth::user()->role : null;
        
        // Change from all() to paginate()
        $locations = Location::paginate(10); // 10 items per page
        
        return view('location', compact('locations', 'userRole'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'building_name' => 'required|string|max:255',
            'floor' => 'required|string|max:255',
            'room' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        Location::create($validated);

        return redirect()->route('locations.index')->with('success', 'Location added successfully.');
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'building_name' => 'required|string|max:255',
            'floor' => 'required|string|max:255',
            'room' => 'required|string|max:255',
            'address' => 'required|string|max:255',
        ]);

        $location->update($validated);

        return redirect()->route('locations.index')->with('success', 'Location updated successfully.');
    }

    public function destroy(Location $location)
    {
        $location->delete();

        return redirect()->route('locations.index')->with('success', 'Location deleted successfully.');
    }
}