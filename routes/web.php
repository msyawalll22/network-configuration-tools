<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\NetworkSwitchController;
use App\Http\Controllers\SwitchInterfaceController;
use App\Http\Controllers\SwitchModelController;
use App\Http\Controllers\ModelPortController;
use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DevicePortController;
use App\Http\Controllers\RoutingEntryController;
use App\Http\Controllers\LinkAggregationController;
use App\Http\Controllers\InterfaceVlanController;
use App\Http\Controllers\VlanController;
use App\Http\Controllers\SwitchVlanController; // <-- Add this at the top with other imports
use App\Http\Controllers\LagInterfaceController;
use App\Http\Controllers\NetworkCommandController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ADController;


Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication routes
Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('login', [AuthenticatedSessionController::class, 'store']);
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');


Route::middleware('auth')->group(function () {

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

   // Projects resource routes
Route::resource('projects', ProjectController::class);
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
Route::post('/projects/{project}/assign-user', [ProjectController::class, 'assignUser'])
    ->middleware('auth')
    ->name('projects.assign-user');
    Route::delete('/projects/{project}/members', [ProjectController::class, 'removeUser'])->name('projects.members.remove');
// AD Integration routes
Route::get('/ad-users', [ProjectController::class, 'fetchADUsers']);
Route::post('/projects/{project}/assign-user', [ProjectController::class, 'assignUser'])->name('projects.assign-user');



    // Nested switches and interfaces under projects
    Route::resource('projects.switches', NetworkSwitchController::class);

    Route::resource('projects.switches.interfaces', SwitchInterfaceController::class);

    // Switch model routes
    Route::resource('models', SwitchModelController::class);

    // Configure ports page for a model
    Route::get('/models/{model}/configure', [SwitchModelController::class, 'configure'])->name('models.configure');

    // JSON API: Fetch switch model + ports for auto-fill
    Route::get('/switch-models/{id}/with-ports', [SwitchModelController::class, 'getModelWithPorts'])->name('models.withPorts');

    // ModelPort routes
    Route::get('/models/{model}/ports', [ModelPortController::class, 'getPortsByModel'])->name('models.ports.get');
    Route::post('/models/{model}/ports', [ModelPortController::class, 'store'])->name('models.ports.store');
    Route::put('/models/{model}/ports/{port}', [ModelPortController::class, 'update'])->name('models.ports.update');
Route::delete('/models/{model}/ports/{port}', [ModelPortController::class, 'destroy'])->name('models.ports.destroy');


    // Location routes
    Route::resource('locations', LocationController::class);
    Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');



    // Device port routes
    Route::get('/ports/{id}', [DevicePortController::class, 'show'])->name('ports.show');
    Route::post('/ports', [DevicePortController::class, 'store'])->name('ports.store');
    Route::put('/ports/{id}', [DevicePortController::class, 'update'])->name('ports.update');
    Route::delete('/ports/{id}', [DevicePortController::class, 'destroy'])->name('ports.destroy');
    Route::resource('device_ports', DevicePortController::class);

    // Routing entries
    Route::resource('routing-entries', RoutingEntryController::class);

    // Link aggregations
    Route::resource('link_aggregations', LinkAggregationController::class);

Route::get('/interfaces/{interface}/vlans', [InterfaceVlanController::class, 'edit'])->name('interface.vlans.edit');
Route::post('/interfaces/{interface}/vlans', [InterfaceVlanController::class, 'update'])->name('interface.vlans.update');
Route::get('/projects/{project}/switches/{switch}/vlans', [InterfaceVlanController::class, 'getVlans']);

// VLANs assigned to a specific switch
Route::get('/switches/{switch}/vlans', [SwitchVlanController::class, 'index'])->name('switch.vlans.index');
Route::post('/switches/{switch}/vlans', [SwitchVlanController::class, 'store'])->name('switch.vlans.store');
Route::put('/switches/{switch}/vlans/{vlan}', [SwitchVlanController::class, 'update'])->name('switch.vlans.update');
Route::delete('/switches/{switch}/vlans/{vlan}', [SwitchVlanController::class, 'destroy'])->name('switch.vlans.destroy');
Route::get('/switches/{switch}/available-vlans', [SwitchVlanController::class, 'availableVlans']);



Route::resource('vlans', VlanController::class);


Route::get('/laginterface/{id}/edit', [LagInterfaceController::class, 'edit'])->name('laginterface.edit');

Route::put('/laginterface/{id}', [LagInterfaceController::class, 'update'])->name('laginterface.update');


Route::get('/projects/{project}/commands', [NetworkCommandController::class, 'generateProjectCommands'])->name('projects.commands');
Route::get('/switches/{switch}/commands', [NetworkCommandController::class, 'generateSwitchCommands'])->name('switches.commands');
Route::get('/projects/{project}/commands', [NetworkCommandController::class, 'showSwitches'])->name('projects.commands');
Route::get('/switches/{switch}/commands', [NetworkCommandController::class, 'generateSwitchCommands'])->name('switches.commands');


Route::get('/network', function () {
    return view('network_dashboard');
});

Route::get('/my-profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/my-profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.update.avatar');




});

require __DIR__.'/auth.php';
