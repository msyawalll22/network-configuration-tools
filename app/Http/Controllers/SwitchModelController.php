<?php

namespace App\Http\Controllers;

use App\Models\SwitchModel;
use Illuminate\Http\Request;

class SwitchModelController extends Controller
{
    public function index()
    {
        $models = SwitchModel::paginate(10);
        return view('model', compact('models'));
    }

    public function create()
    {
        // Will be handled by modal in the main view
        return redirect()->route('models.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vendor' => 'required|string|in:Cisco,Huawei,H3C,Juniper,MikroTik,Arista,TP-Link,Netgear,D-Link',
            'model_name' => 'required|string|max:50',
            'port_count' => 'required|integer|min:1|max:512',
            'notes' => 'nullable|string',
        ]);

        $exists = SwitchModel::where('vendor', $validated['vendor'])
                    ->where('model_name', $validated['model_name'])
                    ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['model_name' => 'This switch model already exists for the specified vendor.']);
        }

        SwitchModel::create($validated);

        return redirect()->route('models.index')->with('success', 'Switch model created successfully.');
    }

    public function show(SwitchModel $model)
    {
        $model->load('modelPorts');
        return view('model', compact('model'));
    }

    public function edit(SwitchModel $model)
    {
        // Will be handled by modal in the main view
        return redirect()->route('models.show', $model->id);
    }

    public function update(Request $request, SwitchModel $model)
    {
        $validated = $request->validate([
          'vendor' => 'required|string|in:Cisco,Huawei,H3C,Juniper,MikroTik,Arista,TP-Link,Netgear,D-Link',
            'model_name' => 'required|string|max:50',
            'port_count' => 'required|integer|min:1|max:512',
            'notes' => 'nullable|string',
        ]);

        $exists = SwitchModel::where('vendor', $validated['vendor'])
                    ->where('model_name', $validated['model_name'])
                    ->where('id', '!=', $model->id)
                    ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['model_name' => 'Another switch model with this vendor and name already exists.']);
        }

        $model->update($validated);

        return redirect()->route('models.show', $model->id)
            ->with('success', 'Switch model updated successfully.');
    }

    public function destroy(SwitchModel $model)
    {
        $model->delete();
        return redirect()->route('models.index')->with('success', 'Switch model deleted successfully.');
    }

    public function configure($id)
    {
        $model = SwitchModel::with('modelPorts')->findOrFail($id);
        return view('model', compact('model'));
    }

    public function getModelWithPorts($id)
    {
        $model = SwitchModel::with('modelPorts')->findOrFail($id);
        return response()->json([
            'model' => $model,
            'ports' => $model->modelPorts,
        ]);
    }
}