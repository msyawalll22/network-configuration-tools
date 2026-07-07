<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Switches for {{ $project->name }} | InfraNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user" content="{{ Auth::user()->username }}">
    <meta name="user-role" content="{{ $userRole ?? '' }}">
    <link href="{{ asset('css/switches.css') }}" rel="stylesheet">
</head>
<body>
<!-- Notification Container -->
<div class="notification-container" id="notificationContainer"></div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <div>
                <h1 class="page-title">
                    <i class="bi bi-router"></i> {{ $project->name }} Switches
                </h1>
                <p class="text-muted mb-0">Manage network switches for this project</p>
            </div>
            
            <div class="d-flex align-items-center">
                @auth
                    <div class="d-flex align-items-center me-4">
                        <div class="avatar me-2">
                            {{ strtoupper(substr(auth()->user()->username, 0, 3)) }}
                        </div>
                        <div>
                            <div class="fw-medium">{{ auth()->user()->username }}</div>
                            <small class="text-muted">Role: {{ ucfirst($userRole) }}</small>
                        </div>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm me-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-person-plus me-1"></i> Register
                    </a>
                @endauth
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">All Switches</h5>
                        <div class="d-flex align-items-center">
                            <div class="input-group input-group-sm me-3" style="max-width: 200px;">
                                <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control form-control-sm" placeholder="Search..." id="switchSearch">
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        @if($switches->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Hostname</th>
                                            <th>Model</th>
                                            <th>Location</th>
                                            <th>IP Address</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($switches as $switch)
                                            <tr>
                                                <td>
                                                    <strong>{{ $switch->hostname }}</strong>
                                                    <div class="text-muted small">{{ $switch->vendor ?? 'Generic' }}</div>
                                                </td>
                                                <td>
                                                    {{ $switch->model->model_name ?? 'N/A' }}
                                                    <div class="text-muted small">{{ $switch->model->port_count ?? 'N/A' }} ports</div>
                                                </td>
                                               <td>
    {{ $switch->location->site_name ?? 'N/A' }}
    <div class="text-muted small">
        {{ $switch->location->building_name ?? '' }}
        {{ $switch->location->floor ? ' • Floor ' . $switch->location->floor : '' }}
        {{ $switch->location->room ? ' • Room ' . $switch->location->room : '' }}
    </div>
    @if(!empty($switch->location->address))
        <div class="text-muted small">
            {{ $switch->location->address }}
        </div>
    @endif
</td>

                                                <td>{{ $switch->ip_address ?? '-' }}</td>
                                                <td>
                                                    <span class="badge bg-success">Online</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        @if(in_array($userRole, ['owner', 'editor']))
                                                            <div class="btn-group" role="group">
                                                                <a class="btn btn-sm btn-outline-primary" href="{{ route('projects.switches.interfaces.index', [$project->id, $switch->id]) }}">
                                                                    <i class="bi bi-ethernet"></i> Interfaces
                                                                </a>
                                                               <button class="btn btn-sm btn-outline-primary vlan-assign-btn"
        data-switch-id="{{ $switch->id }}"
        data-switch-name="{{ $switch->hostname }}">
    <i class="bi bi-tag"></i> VLANs
</button>
                                                                <button class="btn btn-sm btn-outline-primary generate-commands-btn"
                                                                        data-switch-id="{{ $switch->id }}"
                                                                        data-switch-name="{{ $switch->hostname }}">
                                                                    <i class="bi bi-terminal me-1"></i> Commands
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-primary edit-switch-btn"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#editSwitchModal"
                                                                    data-id="{{ $switch->id }}"
                                                                    data-hostname="{{ $switch->hostname }}"
                                                                    data-description="{{ $switch->description }}"
                                                                    data-model_id="{{ $switch->model_id }}"
                                                                    data-location_id="{{ $switch->location_id }}"
                                                                    data-ip_address="{{ $switch->ip_address }}"
                                                                    data-management_vlan="{{ $switch->management_vlan }}"
                                                                    data-vendor="{{ $switch->vendor }}"
                                                                    data-model_name="{{ $switch->model_name }}">
                                                                    <i class="bi bi-pencil"></i> Edit
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-danger delete-switch-btn"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#deleteSwitchModal"
                                                                    data-id="{{ $switch->id }}"
                                                                    data-hostname="{{ $switch->hostname }}">
                                                                    <i class="bi bi-trash"></i> Delete
                                                                </button>
                                                            </div>
                                                        @else
                                                            <a href="{{ route('projects.switches.interfaces.index', [$project->id, $switch->id]) }}" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-ethernet"></i>
                                                            </a>
                                                            <a href="{{ route('switch.vlans.index', $switch->id) }}" 
                                                               class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-tag"></i>
                                                            </a>
                                                            <button class="btn btn-sm btn-outline-primary generate-commands-btn"
                                                                    data-switch-id="{{ $switch->id }}"
                                                                    data-switch-name="{{ $switch->hostname }}">
                                                                <i class="bi bi-terminal me-1"></i> Commands
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state text-center py-5">
                                <i class="bi bi-router text-muted" style="font-size: 3rem;"></i>
                                <h5 class="mt-3">No switches found</h5>
                                <p class="text-muted">Get started by adding your first network switch</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        @if(in_array($userRole, ['owner', 'editor']))
                            <button class="btn btn-outline-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#addSwitchModal">
                                <i class="bi bi-plus-lg me-2"></i> Add New Switch
                            </button>
                        @else
                            <button class="btn btn-outline-primary w-100 mb-2 disabled-btn">
                                <i class="bi bi-plus-lg me-2"></i> Add New Switch
                            </button>
                        @endif
                        
                        <a href="{{ route('projects.show', $project->id) }}" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="bi bi-folder me-2"></i> Back to Project
                        </a>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Switch Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Total Switches</span>
                                <strong>{{ $switches->count() }}</strong>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Online</span>
                                <strong>{{ $switches->count() }}</strong>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Offline</span>
                                <strong>0</strong>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Total Ports</span>
                                <strong>{{ $switches->sum(function($switch) { return $switch->model->port_count ?? 0; }) }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Switch Modal -->
<div class="modal fade" id="addSwitchModal" tabindex="-1" aria-labelledby="addSwitchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('projects.switches.store', $project) }}" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                @if ($errors->any() && session('form') === 'add')
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong><i class="bi bi-exclamation-triangle-fill"></i> Validation errors occurred:</strong>
                        <ul class="mt-2 mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row g-3">
                    <!-- Basic Information Section -->
                    <div class="col-md-6">
                        <div class="card h-100 border-primary">
                            <div class="card-header bg-primary text-white">
                                <i class="bi bi-info-circle me-2"></i>Basic Information
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="add-hostname" class="form-label">Hostname <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-pc-display"></i></span>
                                        <input type="text" name="hostname" id="add-hostname" class="form-control" 
                                               placeholder="e.g., SW-01-BLDG-A" required value="{{ old('hostname') }}">
                                    </div>
                                    <small class="text-muted">Unique identifier for the switch</small>
                                </div>

                                <div class="mb-3">
                                    <label for="add-description" class="form-label">Description</label>
                                    <textarea name="description" id="add-description" class="form-control" 
                                              rows="2" placeholder="Optional description">{{ old('description') }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="add-location_id" class="form-label">Location <span class="text-danger">*</span></label>
                                    <select name="location_id" id="add-location_id" class="form-select" required>
                                        <option value="" disabled {{ old('location_id') ? '' : 'selected' }}>Select location</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                                {{ $location->site_name }} - {{ $location->building_name }} (Floor {{ $location->floor }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hardware Specifications Section -->
                    <div class="col-md-6">
                        <div class="card h-100 border-primary">
                            <div class="card-header bg-primary text-white">
                                <i class="bi bi-cpu me-2"></i>Hardware Specifications
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="add-model_id" class="form-label">Model <span class="text-danger">*</span></label>
                                    <select name="model_id" id="add-model_id" class="form-select" required>
                                        <option value="" disabled {{ old('model_id') ? '' : 'selected' }}>Select switch model</option>
                                        @foreach($models as $model)
                                            <option
                                                value="{{ $model->id }}"
                                                data-port_count="{{ $model->port_count ?? 0 }}"
                                                data-vendor="{{ $model->vendor ?? '' }}"
                                                data-model_name="{{ $model->model_name ?? '' }}"
                                                {{ old('model_id') == $model->id ? 'selected' : '' }}
                                            >
                                                {{ $model->vendor }} {{ $model->model_name }} ({{ $model->port_count ?? 0 }} ports)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label for="add-vendor" class="form-label">Vendor</label>
                                        <input type="text" name="vendor" id="add-vendor" class="form-control" 
                                               placeholder="e.g., Cisco" value="{{ old('vendor') }}" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Port Count</label>
                                        <input type="text" class="form-control" id="add-port-count-display" readonly>
                                        <input type="hidden" name="ports" id="add-port-count" value="{{ old('ports') }}">
                                    </div>
                                </div>

                                <div class="mb-3 mt-3">
                                    <label for="add-model_name" class="form-label">Model Name</label>
                                    <input type="text" name="model_name" id="add-model_name" class="form-control" 
                                           value="{{ old('model_name') }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Network Configuration Section -->
                    <div class="col-12">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <i class="bi bi-hdd-network me-2"></i>Network Configuration
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="add-ip_address" class="form-label">IP Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-ethernet"></i></span>
                                            <input type="text" name="ip_address" id="add-ip_address" class="form-control" 
                                                   placeholder="e.g., 192.168.1.1" value="{{ old('ip_address') }}">
                                        </div>
                                        <small class="text-muted">Management IP address (optional)</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="add-management_vlan" class="form-label">Management VLAN</label>
                                        <div class="input-group">
                                            <span class="input-group-text">VLAN</span>
                                            <input type="number" name="management_vlan" id="add-management_vlan" class="form-control" 
                                                   placeholder="e.g., 100" min="1" max="4094" value="{{ old('management_vlan') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Save Switch
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Switch Modal -->
<div class="modal fade" id="editSwitchModal" tabindex="-1" aria-labelledby="editSwitchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="editSwitchForm" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editSwitchModalLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Network Switch
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                @if ($errors->any() && session('form') === 'edit')
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong><i class="bi bi-exclamation-triangle-fill"></i> Validation errors occurred:</strong>
                        <ul class="mt-2 mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <input type="hidden" name="switch_id" id="edit-switch_id">

                <div class="row g-3">
                    <!-- Basic Information Section -->
                    <div class="col-md-6">
                        <div class="card h-100 border-primary">
                            <div class="card-header bg-primary text-white">
                                <i class="bi bi-info-circle me-2"></i>Basic Information
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="edit-hostname" class="form-label">Hostname <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-pc-display"></i></span>
                                        <input type="text" name="hostname" id="edit-hostname" class="form-control" required>
                                    </div>
                                    <small class="text-muted">Unique identifier for the switch</small>
                                </div>

                                <div class="mb-3">
                                    <label for="edit-description" class="form-label">Description</label>
                                    <textarea name="description" id="edit-description" class="form-control" rows="2"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="edit-location_id" class="form-label">Location <span class="text-danger">*</span></label>
                                    <select name="location_id" id="edit-location_id" class="form-select" required>
                                        <option value="" disabled>Select location</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}">
                                                {{ $location->site_name }} - {{ $location->building_name }} (Floor {{ $location->floor }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hardware Specifications Section -->
                    <div class="col-md-6">
                        <div class="card h-100 border-primary">
                            <div class="card-header bg-primary text-white">
                                <i class="bi bi-cpu me-2"></i>Hardware Specifications
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label for="edit-model_id" class="form-label">Model</label>
                                    <select name="model_id" id="edit-model_id" class="form-select" disabled>
                                        <option value="" disabled>Select switch model</option>
                                        @foreach($models as $model)
                                            <option
                                                value="{{ $model->id }}"
                                                data-port_count="{{ $model->port_count ?? 0 }}"
                                                data-vendor="{{ $model->vendor ?? '' }}"
                                                data-model_name="{{ $model->model_name ?? '' }}"
                                            >
                                                {{ $model->vendor }} {{ $model->model_name }} ({{ $model->port_count ?? 0 }} ports)
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="model_id" id="edit-model_id-hidden">
                                    <small class="text-muted">Model cannot be changed after creation</small>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label for="edit-vendor" class="form-label">Vendor</label>
                                        <input type="text" name="vendor" id="edit-vendor" class="form-control" readonly>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Port Count</label>
                                        <input type="text" class="form-control" id="edit-port-count-display" readonly>
                                        <input type="hidden" name="ports" id="edit-port-count">
                                    </div>
                                </div>

                                <div class="mb-3 mt-3">
                                    <label for="edit-model_name" class="form-label">Model Name</label>
                                    <input type="text" name="model_name" id="edit-model_name" class="form-control" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Network Configuration Section -->
                    <div class="col-12">
                        <div class="card border-primary">
                            <div class="card-header bg-primary text-white">
                                <i class="bi bi-hdd-network me-2"></i>Network Configuration
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="edit-ip_address" class="form-label">IP Address</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="bi bi-ethernet"></i></span>
                                            <input type="text" name="ip_address" id="edit-ip_address" class="form-control">
                                        </div>
                                        <small class="text-muted">Management IP address (optional)</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="edit-management_vlan" class="form-label">Management VLAN</label>
                                        <div class="input-group">
                                            <span class="input-group-text">VLAN</span>
                                            <input type="number" name="management_vlan" id="edit-management_vlan" class="form-control" min="1" max="4094">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete Switch Modal -->
<div class="modal fade" id="deleteSwitchModal" tabindex="-1" aria-labelledby="deleteSwitchModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="deleteSwitchForm" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteSwitchModalLabel">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the switch: <strong id="delete-switch-hostname"></strong>?</p>
                <p class="text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash me-1"></i> Delete Switch
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Command Modal -->
<div class="modal fade" id="commandModal" tabindex="-1" aria-labelledby="commandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="commandModalLabel">Switch Configuration Commands</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div class="btn-group-custom">
    <button class="btn btn-outline-primary" onclick="copyCommands()">
        <i class="bi bi-clipboard"></i> Copy All
    </button>
    <button class="btn btn-outline-success" onclick="downloadCommands('txt')">
        <i class="bi bi-download"></i> Download .txt
    </button>
    <button class="btn btn-outline-info" onclick="downloadCommands('cfg')">
        <i class="bi bi-download"></i> Download .cfg
    </button>
</div>

                <div class="loading-spinner" id="commandLoading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p>Generating configuration commands...</p>
                </div>

                <div class="command-box fade-in" id="commandBox"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- VLAN Management Modal -->
<div class="modal fade modern-modal" id="vlanManagementModal" tabindex="-1" aria-labelledby="vlanManagementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="vlanManagementModalLabel">VLAN Management</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="vlanManagementContent">
                    <!-- Content will be loaded via AJAX -->
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3">Loading VLAN management...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Assign VLAN Modal -->
<div class="modal fade modern-modal" id="assignVlanModal" tabindex="-1" aria-labelledby="assignVlanModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="assignVlanForm" class="modal-content">
            @csrf
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="assignVlanModalLabel">Assign VLAN to Switch</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="vlanErrors" class="alert alert-danger d-none"></div>

                <input type="hidden" name="switch_id" id="assign-switch-id">

                <div class="mb-3">
                    <label for="assign-vlan-id" class="form-label">Assign New VLAN</label>
                    <select name="vlan_id" id="assign-vlan-id" class="form-select">
                        <option value="">-- Select VLAN --</option>
                        @foreach($allVlans as $vlan)
                            <option 
                                value="{{ $vlan->id }}"
                                data-vlan-id="{{ $vlan->id }}"
                                data-vlan-name="{{ $vlan->name }}"
                                data-assigned="{{ $vlan->is_assigned ? 1 : 0 }}"
                                class="{{ $vlan->is_assigned ? 'text-muted' : '' }}"
                                {{ $vlan->is_assigned ? 'disabled' : '' }}>
                                [{{ $vlan->id }}] {{ $vlan->name }}{{ $vlan->is_assigned ? ' (already assigned)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- 🔻 ADDED: Unassign VLAN Dropdown -->
                <div class="mb-3" id="unassign-vlan-wrapper" style="display: none;">
                    <label for="unassign-vlan-id" class="form-label">Unassign Existing VLAN</label>
                    <select id="unassign-vlan-id" class="form-select">
                        <option value="">-- Select VLAN to unassign --</option>
                    </select>
                    <button type="button" id="unassign-vlan-btn" class="btn btn-danger btn-sm mt-2">Unassign</button>
                </div>
                <!-- 🔺 END -->

                <div class="mb-3">
                    <label for="assign-primary-ip" class="form-label">Primary IP</label>
                    <input type="text" name="primary_ip" id="assign-primary-ip" class="form-control" placeholder="e.g., 192.168.1.1">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Assign VLAN</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const assignModal = document.getElementById('assignVlanModal');
    const modalInstance = new bootstrap.Modal(assignModal);

    // Assign VLAN button click handler
    document.querySelectorAll('.vlan-assign-btn').forEach(button => {
        button.addEventListener('click', function () {
            const switchId = this.getAttribute('data-switch-id');
            const switchName = this.getAttribute('data-switch-name');
            const vlanSelect = document.getElementById('assign-vlan-id');
            const errorDiv = document.getElementById('vlanErrors');
            const assignForm = document.getElementById('assignVlanForm');

            // Set form data
            assignForm.action = `/switches/${switchId}/vlans`;
            document.getElementById('assignVlanModalLabel').textContent = `Assign VLAN to ${switchName}`;
            document.getElementById('assign-switch-id').value = switchId;
            document.getElementById('assign-primary-ip').value = '';
            errorDiv.classList.add('d-none');

            // Loading placeholder
            vlanSelect.innerHTML = '<option value="">Loading VLANs...</option>';
            vlanSelect.disabled = true;

            // Show modal immediately
            modalInstance.show();

            // Fetch available VLANs and assigned VLANs for the switch
            fetch(`/switches/${switchId}/vlans`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                // Filter unassigned VLANs for dropdown
                const assignedIds = data.assignedVlans.map(v => v.id);
                const availableVlans = data.allVlans.filter(vlan => !assignedIds.includes(vlan.id));

                vlanSelect.innerHTML = '<option value="">-- Select VLAN --</option>';
                availableVlans.forEach(vlan => {
                    const opt = document.createElement('option');
                    opt.value = vlan.id;
                    opt.setAttribute('data-vlan-id', vlan.id);
                    opt.setAttribute('data-vlan-name', vlan.name);
                    opt.textContent = `[${vlan.id}] ${vlan.name}`;
                    vlanSelect.appendChild(opt);
                });
                vlanSelect.disabled = false;

                // Show assigned VLANs below
                updateAssignedVlansSection(data.assignedVlans);
            })
            .catch(error => {
                console.error('Error fetching VLANs:', error);
                vlanSelect.innerHTML = '<option value="">Error loading VLANs</option>';
            });
        });
    });

    // Update assigned VLANs list
    function updateAssignedVlansSection(vlans) {
        const container = document.getElementById('assignedVlansContainer') || createAssignedVlansContainer();
        container.innerHTML = '';

        if (!vlans.length) {
            container.innerHTML = '<div class="text-muted">No VLANs currently assigned to this switch.</div>';
            return;
        }

        vlans.forEach(vlan => {
            const row = document.createElement('div');
            row.className = 'd-flex justify-content-between align-items-center border rounded p-2 mb-2';
            row.innerHTML = `
                <div>
                    <strong>[${vlan.id}] ${vlan.name}</strong>
                    ${vlan.primary_ip ? `<div class="text-muted small">${vlan.primary_ip}</div>` : ''}
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger unassign-vlan-btn"
                    data-vlan-id="${vlan.id}" data-switch-id="${document.getElementById('assign-switch-id').value}">
                    Unassign
                </button>
            `;
            container.appendChild(row);
        });

        container.querySelectorAll('.unassign-vlan-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const vlanId = this.getAttribute('data-vlan-id');
                const switchId = this.getAttribute('data-switch-id');
                unassignVlan(switchId, vlanId);
            });
        });
    }

    // Create assigned VLAN container if missing
    function createAssignedVlansContainer() {
        const formBody = assignModal.querySelector('.modal-body');
        const div = document.createElement('div');
        div.id = 'assignedVlansContainer';
        div.className = 'mb-3';
        formBody.appendChild(div);
        return div;
    }

    // Handle unassign VLAN
    function unassignVlan(switchId, vlanId) {
        if (!confirm('Are you sure you want to unassign this VLAN?')) return;

        fetch(`/switches/${switchId}/vlans/${vlanId}`, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification('VLAN unassigned successfully!', 'success');
                document.querySelector(`.vlan-assign-btn[data-switch-id="${switchId}"]`).click();
            } else {
                showNotification(data.message || 'Failed to unassign VLAN', 'danger');
            }
        })
        .catch(err => {
            console.error(err);
            showNotification('Error unassigning VLAN', 'danger');
        });
    }

    // Submit form to assign VLAN
    document.getElementById('assignVlanForm')?.addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const submitButton = form.querySelector('button[type="submit"]');
        const originalText = submitButton.innerHTML;

        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Assigning...';
        submitButton.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showNotification('VLAN assigned successfully!', 'success');
                document.querySelector(`.vlan-assign-btn[data-switch-id="${form.switch_id.value}"]`).click();
            } else {
                const errorDiv = document.getElementById('vlanErrors');
                errorDiv.innerHTML = '';
                if (data.errors) {
                    errorDiv.innerHTML = '<ul class="mb-0">' +
                        Object.values(data.errors).map(err => `<li>${err}</li>`).join('') +
                        '</ul>';
                } else {
                    errorDiv.textContent = data.message || 'Error assigning VLAN.';
                }
                errorDiv.classList.remove('d-none');
            }
        })
        .catch(err => {
            showNotification('Error: ' + err.message, 'danger');
        })
        .finally(() => {
            submitButton.innerHTML = originalText;
            submitButton.disabled = false;
        });
    });
});

// Simple notification
function showNotification(message, type = 'success') {
    const container = document.createElement('div');
    container.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3`;
    container.style.zIndex = 9999;
    container.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    document.body.appendChild(container);
    setTimeout(() => container.remove(), 5000);
}
</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Function to update port count and vendor when model changes
    function updateModelDetails(selectElement, prefix) {
        const selectedOption = selectElement.selectedOptions[0];
        if (!selectedOption) return;

        const portCount = selectedOption.getAttribute('data-port_count') || 0;
        const vendor = selectedOption.getAttribute('data-vendor') || '';
        const modelName = selectedOption.getAttribute('data-model_name') || '';

        document.getElementById(`${prefix}-port-count-display`).value = `${portCount} ports`;
        document.getElementById(`${prefix}-port-count`).value = portCount;
        document.getElementById(`${prefix}-vendor`).value = vendor;
        document.getElementById(`${prefix}-model_name`).value = modelName;
    }

    // Edit button click handler: populate edit modal form fields
    document.querySelectorAll('.edit-switch-btn').forEach(button => {
        button.addEventListener('click', () => {
            const switchId = button.getAttribute('data-id');
            const form = document.getElementById('editSwitchForm');
            form.action = `/projects/{{ $project->id }}/switches/${switchId}`;

            // Populate fields
            document.getElementById('edit-switch_id').value = switchId;
            document.getElementById('edit-hostname').value = button.getAttribute('data-hostname');
            document.getElementById('edit-description').value = button.getAttribute('data-description') || '';
            document.getElementById('edit-model_id').value = button.getAttribute('data-model_id');
            document.getElementById('edit-location_id').value = button.getAttribute('data-location_id');
            document.getElementById('edit-ip_address').value = button.getAttribute('data-ip_address') || '';
            document.getElementById('edit-management_vlan').value = button.getAttribute('data-management_vlan') || '';
            document.getElementById('edit-vendor').value = button.getAttribute('data-vendor') || '';
            document.getElementById('edit-model_name').value = button.getAttribute('data-model_name') || '';

            // Trigger model change to update port count
            const modelSelect = document.getElementById('edit-model_id');
            updateModelDetails(modelSelect, 'edit');
        });
    });

    // Delete button click handler: set form action and display switch hostname
    document.querySelectorAll('.delete-switch-btn').forEach(button => {
        button.addEventListener('click', () => {
            const switchId = button.getAttribute('data-id');
            const switchHostname = button.getAttribute('data-hostname');
            const form = document.getElementById('deleteSwitchForm');
            form.action = `/projects/{{ $project->id }}/switches/${switchId}`;
            document.getElementById('delete-switch-hostname').textContent = switchHostname;
        });
    });

    // Auto-fill add modal fields when model is selected
    const addModelSelect = document.getElementById('add-model_id');
    if (addModelSelect) {
        addModelSelect.addEventListener('change', () => {
            updateModelDetails(addModelSelect, 'add');
        });
        
        // Initialize on load if there's a selected value
        if (addModelSelect.value) {
            updateModelDetails(addModelSelect, 'add');
        }
    }

    // Auto-fill edit modal fields when model changes
    const editModelSelect = document.getElementById('edit-model_id');
    if (editModelSelect) {
        editModelSelect.addEventListener('change', () => {
            updateModelDetails(editModelSelect, 'edit');
        });
    }

    // If validation errors from add form exist, open add modal on page load
    @if ($errors->any() && session('form') === 'add')
        const addModal = new bootstrap.Modal(document.getElementById('addSwitchModal'));
        addModal.show();
    @endif

    // If validation errors from edit form exist, open edit modal on page load
    @if ($errors->any() && session('form') === 'edit')
        const editModalInstance = new bootstrap.Modal(document.getElementById('editSwitchModal'));
        editModalInstance.show();
    @endif

    // Switch search functionality
    const switchSearch = document.getElementById('switchSearch');
    if (switchSearch) {
        switchSearch.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }

    // Initialize command modal
    const commandModal = new bootstrap.Modal(document.getElementById('commandModal'));
});

// Command generation functions
function showCommandsModal(switchId, switchName) {
    const modalTitle = document.getElementById('commandModalLabel');
    const loadingElement = document.getElementById('commandLoading');
    const commandContent = document.getElementById('commandBox');
    
    // Update modal title
    modalTitle.textContent = `Configuration for ${switchName}`;
    
    // Show loading state
    loadingElement.style.display = 'block';
    commandContent.style.display = 'none';
    commandContent.innerHTML = '';
    
    // Show modal
    const commandModal = new bootstrap.Modal(document.getElementById('commandModal'));
    commandModal.show();
    
    // Fetch commands
    fetch(`/switches/${switchId}/commands`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            // Format the commands with proper styling
            const formattedCommands = formatCommands(data.commands);
            commandContent.innerHTML = formattedCommands;
            loadingElement.style.display = 'none';
            commandContent.style.display = 'block';
        })
        .catch(error => {
            commandContent.innerHTML = `<div class="alert alert-danger">Error: ${error.message}</div>`;
            loadingElement.style.display = 'none';
            commandContent.style.display = 'block';
        });
}

function formatCommands(commands) {
    // Split commands by line and format them
    const lines = commands.split('\n');
    let formattedOutput = '';
    
    lines.forEach(line => {
        if (line.trim() === '') {
            formattedOutput += '\n';
        } else if (line.startsWith('!') || line.startsWith('#')) {
            formattedOutput += `<span class="comment">${line}</span>\n`;
        } else if (line.startsWith('hostname') || line.startsWith('interface') || 
                   line.startsWith('vlan') || line.startsWith('ip address')) {
            formattedOutput += `<span class="command">${line}</span>\n`;
        } else if (line.startsWith(' ') || line.startsWith('\t')) {
            formattedOutput += `<span class="config">${line}</span>\n`;
        } else if (line.includes('>') || line.includes('#')) {
            formattedOutput += `<span class="prompt">${line}</span>\n`;
        } else {
            formattedOutput += `${line}\n`;
        }
    });
    
    return formattedOutput;
}

function copyCommands() {
    const commands = document.getElementById('commandBox').textContent;
    navigator.clipboard.writeText(commands)
        .then(() => {
            showNotification('Commands copied to clipboard!', 'success');
        })
        .catch(() => showNotification('Failed to copy commands', 'error'));
}

function downloadCommands(fileType) {
    const commands = document.getElementById('commandBox').textContent;
    const switchName = document.getElementById('commandModalLabel').textContent
        .replace('Configuration for ', '')
        .replace(/ /g, '_');
    
    // Determine file extension and MIME type
    const extension = fileType === 'cfg' ? 'cfg' : 'txt';
    const mimeType = fileType === 'cfg' ? 'text/x-config' : 'text/plain';
    
    const blob = new Blob([commands], { type: mimeType });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${switchName}_config.${extension}`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
    
    showNotification(`Commands downloaded as .${extension}!`, 'success');
}

// Generate commands button click handler
document.querySelectorAll('.generate-commands-btn').forEach(button => {
    button.addEventListener('click', () => {
        const switchId = button.getAttribute('data-switch-id');
        const switchName = button.getAttribute('data-switch-name');
        showCommandsModal(switchId, switchName);
    });
});

// Notification functions
function showNotification(message, type = 'success') {
    const container = document.getElementById('notificationContainer');
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    
    const icon = type === 'success' ? 'bi-check-circle' : 
                type === 'error' ? 'bi-exclamation-circle' : 'bi-exclamation-triangle';
    
    notification.innerHTML = `
        <i class="bi ${icon}"></i> ${message}
        <button class="notification-close">&times;</button>
    `;
    
    container.appendChild(notification);
    
    // Show the notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    // Close button handler
    notification.querySelector('.notification-close').addEventListener('click', () => {
        closeNotification(notification);
    });
    
    // Auto-close after 5 seconds
    setTimeout(() => {
        closeNotification(notification);
    }, 5000);
}

function closeNotification(notification) {
    notification.classList.remove('show');
    setTimeout(() => {
        notification.remove();
    }, 300);
}
</script>
</body>
</html>