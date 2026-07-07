<?php

namespace App\Http\Controllers;

use App\Models\ModelPort;
use App\Models\SwitchModel;
use Illuminate\Http\Request;

class ModelPortController extends Controller
{
    public function store(Request $request, SwitchModel $model)
    {
        $validated = $request->validate([
            'port_number' => 'required|string|max:5',
            'port_name' => 'nullable|string|max:50',
            'port_type' => 'required|in:access,trunk,uplink,hybrid',
            'speed' => 'required|in:10Mbps,100Mbps,1Gbps,10Gbps,40Gbps,100Gbps,other',
            'medium' => 'required|in:copper,fiber,other',
            'description' => 'nullable|string|max:255',
        ]);

        // Add model_id to the validated data
        $validated['model_id'] = $model->id;

        ModelPort::create($validated);

        return redirect()->route('models.configure', $model->id)
            ->with('success', 'Port added successfully.');
    }

    public function update(Request $request, SwitchModel $model, ModelPort $port)
    {
        // Verify the port belongs to the model
        if ($port->model_id !== $model->id) {
            abort(403, 'This port does not belong to the specified model');
        }

        $validated = $request->validate([
            'port_number' => 'required|string|max:5',
            'port_name' => 'nullable|string|max:50',
            'port_type' => 'required|in:access,trunk,uplink,hybrid',
            'speed' => 'required|in:10Mbps,100Mbps,1Gbps,10Gbps,40Gbps,100Gbps,other',
            'medium' => 'required|in:copper,fiber,other',
            'description' => 'nullable|string|max:255',
        ]);

        $port->update($validated);

        return redirect()->route('models.configure', $model->id)
            ->with('success', 'Port updated successfully.');
    }

    public function destroy(SwitchModel $model, ModelPort $port)
    {
        // Verify the port belongs to the model
        if ($port->model_id !== $model->id) {
            abort(403, 'This port does not belong to the specified model');
        }

        $port->delete();

        return redirect()->route('models.configure', $model->id)
            ->with('success', 'Port deleted successfully.');
    }

    public function getPortsByModel(SwitchModel $model)
    {
        $ports = $model->modelPorts;
        return response()->json($ports);
    }
}