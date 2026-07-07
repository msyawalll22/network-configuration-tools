<?php

namespace App\Http\Controllers;

use App\Models\NetworkSwitch;
use App\Models\Project;
use App\Models\ModelPort;
use App\Models\DevicePort;
use App\Models\Location;
use Illuminate\Http\Request;
use App\Models\Vlan;

class NetworkSwitchController extends Controller
{
    public function index(Project $project)
    {
        $userRole = $project->userRole();

        if (!in_array($userRole, ['owner', 'editor', 'viewer'])) {
            abort(403, 'Unauthorized access');
        }

        $switches = $project->networkSwitches;
        $models = \App\Models\SwitchModel::with('modelPorts')->get();
        $locations = Location::all();
        $allVlans = Vlan::all(); // ✅ Add this

        return view('switches', compact('project', 'switches', 'userRole', 'models', 'locations', 'allVlans'));
    }

    public function create(Project $project)
    {
        $userRole = $project->userRole();

        if (!in_array($userRole, ['owner', 'editor'])) {
            abort(403, 'You do not have permission to add switches.');
        }

        $models = \App\Models\SwitchModel::with('modelPorts')->get();
        $locations = Location::all();

        return view('switches.create', compact('project', 'models', 'locations'));
    }

    public function store(Request $request, Project $project)
    {
        $userRole = $project->userRole();

        if (!in_array($userRole, ['owner', 'editor'])) {
            abort(403, 'You do not have permission to add switches.');
        }

        $validated = $request->validate([
            'hostname' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'ports' => 'required|integer|min:1|max:512',
            'model_id' => 'required|exists:models,id',
            'location_id' => 'required|exists:locations,id',
            'ip_address' => 'nullable|ip',
            'management_vlan' => 'nullable|integer',
            'vendor' => 'nullable|string|max:255',
            'model_name' => 'nullable|string|max:255',
        ]);

        $validated['project_id'] = $project->id;

        $switch = NetworkSwitch::create($validated);

        $modelPorts = ModelPort::where('model_id', $validated['model_id'])->get();

        foreach ($modelPorts as $port) {
            DevicePort::create([
                'switch_id'    => $switch->id,
                'model_id'     => $port->model_id,
                'port_number'  => $port->port_number,
                'port_name'    => $port->port_name,
                'port_type'    => $port->port_type,
                'speed'        => $port->speed,
                'medium'       => $port->medium ?? null,
                'description'  => $port->description ?? null,
            ]);

            \App\Models\SwitchInterface::create([
                'switch_id'           => $switch->id,
                'port_name'           => $port->port_name,
                'port_number'         => $port->port_number,
                'port_type'                => $port->port_type ?? 'access',
                'speed'               => $port->speed ?? '10Mbps',
                'description'         => $port->description ?? '',
                'is_shutdown'         => false,
                'trunk_allowed_vlans' => '',
            ]);
        }

        return redirect()->route('projects.switches.index', $project)
            ->with('success', 'Switch, ports, and interfaces added successfully.');
    }

    public function edit(Project $project, $switchId)
    {
        $userRole = $project->userRole();

        if (!in_array($userRole, ['owner', 'editor'])) {
            abort(403, 'You do not have permission to edit switches.');
        }

        $networkSwitch = $project->networkSwitches()->findOrFail($switchId);
        $models = \App\Models\SwitchModel::with('modelPorts')->get();
        $locations = Location::all();
        $allVlans = Vlan::all(); // ✅ Add this

        return view('switches.edit', compact('project', 'models', 'locations', 'networkSwitch', 'allVlans'));
    }

    public function update(Request $request, Project $project, $switchId)
    {
        $userRole = $project->userRole();

        if (!in_array($userRole, ['owner', 'editor'])) {
            abort(403, 'You do not have permission to update switches.');
        }

        $networkSwitch = $project->networkSwitches()->findOrFail($switchId);

        $validated = $request->validate([
            'hostname' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'ports' => 'required|integer|min:1|max:512',
            'model_id' => 'required|exists:models,id',
            'location_id' => 'required|exists:locations,id',
            'ip_address' => 'nullable|ip',
            'management_vlan' => 'nullable|integer',
            'vendor' => 'nullable|string|max:255',
            'model_name' => 'nullable|string|max:255',
        ]);

        $networkSwitch->update($validated);

        return redirect()->route('projects.switches.index', $project)->with('success', 'Switch updated successfully.');
    }

    public function destroy(Project $project, $switchId)
    {
        $userRole = $project->userRole();

        if (!in_array($userRole, ['owner', 'editor'])) {
            abort(403, 'You do not have permission to delete switches.');
        }

        $networkSwitch = $project->networkSwitches()->findOrFail($switchId);
        $networkSwitch->delete();

        return redirect()->route('projects.switches.index', $project)->with('success', 'Switch deleted successfully.');
    }
}
