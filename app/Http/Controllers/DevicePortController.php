<?php

namespace App\Http\Controllers;

use App\Models\SwitchModel;
use App\Models\DevicePort;
use Illuminate\Http\Request;
use App\Models\Project;  
use Illuminate\Support\Facades\Auth;
use App\Models\NetworkSwitch;


class DevicePortController extends Controller
{
    // Show the switch model with its ports (with id included)
   public function show($modelId)
{
    // Get the switch model
    $model = SwitchModel::findOrFail($modelId);

    // Assuming you have a relation or a way to get the switch instance from the model:
    // Example: If SwitchModel hasOne Switch, or you fetch Switch by model_id
    $switch = \App\Models\NetworkSwitch::where('model_id', $model->id)->first();

    if (!$switch) {
        // handle case when switch not found
        abort(404, 'Switch not found');
    }

    // Fetch ports by switch_id
    $ports = DevicePort::where('switch_id', $switch->id)->get()->map(function ($port) {
        return [
            'id'          => $port->id,
            'port_number' => $port->port_number,
            'port_type'   => $port->port_type,
            'port_name'   => $port->port_name,
            'speed'       => $port->speed,
            'medium'      => $port->medium,
            'description' => $port->description,
        ];
    });

    $projectId = $model->project_id ?? null;

   return view('port', compact('model', 'ports', 'projectId', 'switch'));

}




    public function store(Request $request)
    {
        $request->validate([
            'model_id'    => 'required|exists:switch_models,id',  // corrected table name to switch_models
            'port_number' => 'required',
            'port_type'   => 'required',
            'port_name'   => 'required',
            'speed'       => 'required',
            'medium'      => 'required|in:copper,fiber,other',  // added validation
            'description' => 'nullable|string|max:255',          // added validation
        ]);

        $port = DevicePort::create([
            'model_id'    => $request->model_id,
            'port_number' => $request->port_number,
            'port_type'   => $request->port_type,
            'port_name'   => $request->port_name,
            'speed'       => $request->speed,
            'medium'      => $request->medium,
            'description' => $request->description,
        ]);

        return response()->json(['port' => $port]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'model_id'    => 'required|exists:switch_models,id',  // corrected table name to switch_models
            'port_number' => 'required',
            'port_type'   => 'required',
            'port_name'   => 'required',
            'speed'       => 'required',
            'medium'      => 'required|in:copper,fiber,other',  // added validation
            'description' => 'nullable|string|max:255',          // added validation
        ]);

        $port = DevicePort::findOrFail($id);

        $port->update([
            'model_id'    => $request->model_id,
            'port_number' => $request->port_number,
            'port_type'   => $request->port_type,
            'port_name'   => $request->port_name,
            'speed'       => $request->speed,
            'medium'      => $request->medium,
            'description' => $request->description,
        ]);

        return response()->json(['port' => $port]);
    }

    public function destroy(DevicePort $port)
    {
        $port->delete();

        return response()->json(['message' => 'Port deleted']);
    }
}
