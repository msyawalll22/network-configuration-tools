<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ isset($model) ? $model->vendor.' '.$model->model_name : 'Switch Models' }} | InfraNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/models.css') }}" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user" content="{{ Auth::user()->username }}">
    <style>
        /* Notification Styles */
        #notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            transition: all 0.3s ease;
            transform: translateX(120%);
        }

        #notification.notification-show {
            transform: translateX(0);
        }

        .notification-content {
            background: white;
            padding: 12px 20px;
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            border-left: 4px solid #28a745;
        }
    </style>
</head>
<body>
    <!-- Notification Container -->
    <div id="notification" class="notification-hidden">
        <div class="notification-content">
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            <span>Updated successfully</span>
        </div>
    </div>

    <div class="app-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <h4>
                    <i class="bi bi-hdd-network me-2"></i>
                    <span>InfraNet</span>
                </h4>
            </div>
            <div class="sidebar-menu">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('projects.index') }}">
                            <i class="bi bi-folder"></i>
                            <span>Projects</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('models.index') }}">
                            <i class="bi bi-hdd"></i>
                            <span>Models</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('locations') }}">
                            <i class="bi bi-geo-alt"></i>
                            <span>Locations</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('vlans') }}">
                            <i class="bi bi-ethernet"></i>
                            <span>VLANs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('link_aggregations') }}">
                            <i class="bi bi-link-45deg"></i>
                            <span>LAGs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('routing-entries') }}">
                            <i class="bi bi-signpost"></i>
                            <span>Routing</span>
                        </a>
                    </li>
                    <li class="nav-item">
    <a class="nav-link" href="{{ url('my-profile') }}">
        <i class="bi bi-person-circle"></i>
        <span>My Profile</span>
    </a>
</li>

                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            @if(isset($model))
                <!-- Model Detail View -->
                <div class="header">
                    <div>
                        <h1 class="page-title">
                            <i class="bi bi-hdd"></i> {{ $model->vendor }} {{ $model->model_name }}
                        </h1>
                        <p class="text-muted mb-0">Switch model details and configuration</p>
                    </div>
                    <div class="d-flex align-items-center">
                        @auth
                            <div class="d-flex align-items-center me-4">
                                <div class="avatar me-2">
                                    {{ strtoupper(substr(auth()->user()->username, 0, 3)) }}
                                </div>
                                <div>
                                    <div class="fw-medium">{{ auth()->user()->username }}</div>
                                    <small class="text-muted">User</small>
                                </div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Model Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-4">
                                    <h6 class="fw-bold">Vendor</h6>
                                    <p class="text-muted">{{ $model->vendor }}</p>
                                </div>
                                <div class="mb-4">
                                    <h6 class="fw-bold">Model Name</h6>
                                    <p class="text-muted">{{ $model->model_name }}</p>
                                </div>
                                <div class="mb-4">
                                    <h6 class="fw-bold">Port Count</h6>
                                    <p class="text-muted">{{ $model->port_count }} ports</p>
                                </div>
                                <div>
                                    <h6 class="fw-bold">Notes</h6>
                                    <p class="text-muted">{{ $model->notes ?? 'No notes provided' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Port Configuration</h5>
                               
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="ports-table">
                                        <thead>
                                            <tr>
                                                <th>Port Number</th>
                                                <th>Port Name</th>
                                                <th>Type</th>
                                                <th>Speed</th>
                                                <th>Medium</th>
                                                <th>Description</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($model->modelPorts as $port)
                                            <tr id="port-{{ $port->id }}">
                                                <td>{{ $port->port_number }}</td>
                                                <td>{{ $port->port_name }}</td>
                                                <td>{{ $port->port_type }}</td>
                                                <td>{{ $port->speed }}</td>
                                                <td>{{ $port->medium }}</td>
                                                <td>{{ $port->description }}</td>
                                                <td>
                                                    <div class="action-buttons">
                                                        <button class="btn-icon btn-edit edit-port-btn" 
                                                                data-id="{{ $port->id }}"
                                                                data-port="{{ json_encode($port) }}"
                                                                data-model-id="{{ $model->id }}"
                                                                title="Edit">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No ports configured yet.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Quick Actions</h5>
                            </div>
                            <div class="card-body">
                                <button class="btn btn-outline-primary w-100 mb-2" 
                                        onclick="openEditModal('{{ $model->id }}', '{{ $model->vendor }}', '{{ $model->model_name }}', '{{ $model->port_count }}', `{{ $model->notes }}`)">
                                    <i class="bi bi-pencil me-2"></i> Edit Model
                                </button>
                                <button class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteModelModal">
                                    <i class="bi bi-trash me-2"></i> Delete Model
                                </button>
                            </div>
                        </div>

                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Model Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <h6 class="fw-bold">Created</h6>
                                    <p class="text-muted">{{ $model->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <h6 class="fw-bold">Last Updated</h6>
                                    <p class="text-muted">{{ $model->updated_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delete Model Modal -->
                <div class="modal fade" id="deleteModelModal" tabindex="-1" aria-labelledby="deleteModelModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header bg-danger text-white">
                                <h5 class="modal-title" id="deleteModelModalLabel">Confirm Deletion</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <p>Are you sure you want to delete this model? This action cannot be undone.</p>
                                <p class="fw-bold">Model: {{ $model->vendor }} {{ $model->model_name }}</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <form action="{{ route('models.destroy', $model->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash me-1"></i> Delete Model
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

               <!-- Edit Model Modal -->
<div class="modal fade" id="editModelModal" tabindex="-1" aria-labelledby="editModelModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content border-0 shadow-lg">
      <form method="POST" action="{{ route('models.update', $model->id) }}">
        @csrf
        @method('PUT')
        <!-- Modal Header -->
        <div class="modal-header text-white" style="background-color: #3730a3; border-radius: 0.3rem 0.3rem 0 0;">
          <h5 class="modal-title fs-5 fw-semibold">
            <i class="bi bi-pc-display me-2"></i>Edit Model
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <!-- Modal Body -->
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="mb-3">
                <label for="editVendor" class="form-label fw-medium">Vendor</label>
                <select class="form-select" id="editVendor" name="vendor" disabled>
                  <option value="">Select Vendor</option>
                  <option value="Cisco">Cisco</option>
                  <option value="Huawei">Huawei</option>
                  <option value="H3C">H3C</option>
                  <option value="Juniper">Juniper</option>
                  <option value="MikroTik">MikroTik</option>
                  <option value="Arista">Arista</option>
                  <option value="TP-Link">TP-Link</option>
                  <option value="Netgear">Netgear</option>
                  <option value="D-Link">D-Link</option>
                </select>
                <input type="hidden" name="vendor" id="editVendorHidden">
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label for="editModelName" class="form-label fw-medium">Model Name</label>
                <input type="text" class="form-control" id="editModelName" name="model_name" disabled>
                <input type="hidden" name="model_name" id="editModelNameHidden">
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label for="editPortCount" class="form-label fw-medium">Port Count</label>
                <select class="form-select" id="editPortCount" name="port_count_display" disabled>
                  <option value="">Select port count</option>
                  <option value="8">8 ports</option>
                  <option value="12">12 ports</option>
                  <option value="16">16 ports</option>
                  <option value="24">24 ports</option>
                  <option value="32">32 ports</option>
                  <option value="48">48 ports</option>
                  <option value="64">64 ports</option>
                  <option value="96">96 ports</option>
                  <option value="128">128 ports</option>
                  <option value="256">256 ports</option>
                </select>
                <input type="hidden" name="port_count" id="hiddenPortCount">
              </div>
            </div>
            
            <div class="col-12">
              <div class="mb-3">
                <label for="editNotes" class="form-label fw-medium">Notes</label>
                <textarea class="form-control" id="editNotes" name="notes" rows="2"
                          placeholder="Optional model notes or specifications"></textarea>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="modal-footer border-top-0 bg-light pt-0">
          <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
            Cancel
          </button>
          <button type="submit" class="btn text-white px-4" style="background-color: #3730a3;">
            <i class="bi bi-save me-1"></i> Save Changes
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

                <!-- Add Port Modal -->
                <div class="modal fade" id="addPortModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add New Port</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form id="addPortForm" action="{{ route('models.ports.store', $model->id) }}" method="POST">
                                @csrf
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Port Number</label>
                                        <input type="number" name="port_number" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Port Name</label>
                                        <input type="text" name="port_name" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Port Type</label>
                                        <select name="port_type" class="form-select" required>
                                            <option value="access">Access</option>
                                            <option value="trunk">Trunk</option>
                                            <option value="uplink">Uplink</option>
                                            <option value="hybrid">Hybrid</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Speed</label>
                                        <select name="speed" class="form-select" required>
                                            <option value="10Mbps">10Mbps</option>
                                            <option value="100Mbps">100Mbps</option>
                                            <option value="1Gbps" selected>1Gbps</option>
                                            <option value="10Gbps">10Gbps</option>
                                            <option value="40Gbps">40Gbps</option>
                                            <option value="100Gbps">100Gbps</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Medium</label>
                                        <select name="medium" class="form-select" required>
                                            <option value="copper" selected>Copper</option>
                                            <option value="fiber">Fiber</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea name="description" class="form-control" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Add Port</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <!-- Edit Port Modal -->
<div class="modal fade" id="editPortModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <!-- Modal Header -->
            <div class="modal-header" style="background-color: #4f46e5; color: white;">
                <h5 class="modal-title fs-5 fw-semibold">
                    <i class="bi bi-ethernet me-2"></i>Edit Port Configuration
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Modal Form -->
            <form id="editPortForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Port Number -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_port_number" class="form-label fw-medium">Port Number</label>
                                <input type="number" name="port_number" id="edit_port_number" class="form-control" required readonly>
                            </div>
                        </div>
                        
                        <!-- Port Name -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_port_name" class="form-label fw-medium">Port Name</label>
                                <input type="text" name="port_name" id="edit_port_name" class="form-control" placeholder="e.g., GigabitEthernet1/0/1" required readonly>
                            </div>
                        </div>
                        
                        <!-- Port Type -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_port_type" class="form-label fw-medium">Port Type</label>
                                <select name="port_type" id="edit_port_type" class="form-select" required>
                                    <option value="access">Access</option>
                                    <option value="trunk">Trunk</option>
                                    <option value="uplink">Uplink</option>
                                    <option value="hybrid">Hybrid</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Speed -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_speed" class="form-label fw-medium">Speed</label>
                                <select name="speed" id="edit_speed" class="form-select" required>
                                    <option value="10Mbps">10Mbps</option>
                                    <option value="100Mbps">100Mbps</option>
                                    <option value="1Gbps">1Gbps</option>
                                    <option value="10Gbps">10Gbps</option>
                                    <option value="40Gbps">40Gbps</option>
                                    <option value="100Gbps">100Gbps</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Medium -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_medium" class="form-label fw-medium">Medium</label>
                                <select name="medium" id="edit_medium" class="form-select" required>
                                    <option value="copper">Copper</option>
                                    <option value="fiber">Fiber</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="edit_description" class="form-label fw-medium">Description</label>
                                <textarea name="description" id="edit_description" class="form-control" rows="2" placeholder="Optional port description"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Modal Footer -->
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn rounded-pill px-4" style="background-color: #4f46e5; color: white;">
                        <i class="bi bi-check-lg me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
            @else
                <!-- Models List View -->
                <div class="header">
                    <div>
                        <h1 class="page-title">
                            <i class="bi bi-hdd"></i> Switch Models
                        </h1>
                        <p class="text-muted mb-0">Manage your network switch models</p>
                    </div>
                    <div class="d-flex align-items-center">
                        @auth
                            <div class="d-flex align-items-center me-4">
                                <div class="avatar me-2">
                                    {{ strtoupper(substr(auth()->user()->username, 0, 3)) }}
                                </div>
                                <div>
                                    <div class="fw-medium">{{ auth()->user()->username }}</div>
                                    <small class="text-muted">User</small>
                                </div>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">All Models</h5>
                        <div class="d-flex align-items-center">
                            <div class="input-group input-group-sm me-3" style="max-width: 200px;">
                                <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control form-control-sm" placeholder="Search...">
                            </div>
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModelModal">
                                <i class="bi bi-plus-lg me-1"></i> Add Model
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($models->count() > 0)
                            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                                @foreach($models as $model)
                                <div class="col">
                                    <div class="card model-card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <h5 class="card-title mb-0">{{ $model->vendor }} {{ $model->model_name }}</h5>
                                                <span class="badge bg-primary">{{ $model->port_count }} ports</span>
                                            </div>
                                            <p class="text-muted mb-3">{{ $model->notes ?? 'No notes provided' }}</p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">{{ $model->created_at->diffForHumans() }}</small>
                                                <a href="{{ route('models.show', $model->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye me-1"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-4">
                                {{ $models->links() }}
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="bi bi-hdd fs-1 text-muted"></i>
                                <h5 class="mt-3">No switch models found</h5>
                                <p class="text-muted">Get started by adding your first switch model</p>
                            </div>
                        @endif
                    </div>
                </div>

             <!-- Add Model Modal -->
<div class="modal fade" id="addModelModal" tabindex="-1" aria-labelledby="addModelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form class="modal-content border-0" method="POST" action="{{ route('models.store') }}">
            @csrf
            <div class="modal-header text-white" style="background-color: #4f46e5; border-bottom: none;">
                <h5 class="modal-title fs-5 fw-bold" id="addModelModalLabel">Add New Device Model</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-gray-50">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="vendor" class="form-label fw-semibold text-gray-700">Vendor <span class="text-danger">*</span></label>
                            <select class="form-select shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" id="vendor" name="vendor" required>
                                <option value="" disabled selected>Select Vendor</option>
                                <option value="Cisco">Cisco</option>
                                <option value="Huawei">Huawei</option>
                                <option value="H3C">H3C</option>
                                <option value="Juniper">Juniper</option>
                                <option value="MikroTik">MikroTik</option>
                                <option value="Arista">Arista</option>
                                <option value="TP-Link">TP-Link</option>
                                <option value="Netgear">Netgear</option>
                                <option value="D-Link">D-Link</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="model_name" class="form-label fw-semibold text-gray-700">Model Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" id="model_name" name="model_name" placeholder="e.g. Catalyst 9200" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="port_count" class="form-label fw-semibold text-gray-700">Port Count <span class="text-danger">*</span></label>
                            <select class="form-select shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" id="port_count" name="port_count" required>
                                <option value="" disabled selected>Select port count</option>
                                <option value="8">8 ports</option>
                                <option value="12">12 ports</option>
                                <option value="16">16 ports</option>
                                <option value="24">24 ports</option>
                                <option value="32">32 ports</option>
                                <option value="48">48 ports</option>
                                <option value="64">64 ports</option>
                                <option value="96">96 ports</option>
                                <option value="128">128 ports</option>
                                <option value="256">256 ports</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="notes" class="form-label fw-semibold text-gray-700">Notes</label>
                            <textarea class="form-control shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" id="notes" name="notes" rows="3" placeholder="Optional notes about this model"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="background-color: #f9fafb; border-top: none;">
                <button type="button" class="btn btn-outline-gray-500 rounded-pill px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Cancel
                </button>
                <button type="submit" class="btn rounded-pill px-4 text-white" style="background-color: #4f46e5;">
                    <i class="bi bi-save me-1"></i> Save Model
                </button>
            </div>
        </form>
    </div>
</div>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Set the selected value and sync to hidden input
        document.addEventListener('DOMContentLoaded', function () {
            const select = document.getElementById('editPortCount');
            const hidden = document.getElementById('hiddenPortCount');

            // You can set the value here dynamically if using JS render
            const selectedValue = "{{ old('port_count', $model->port_count ?? '') }}";
            select.value = selectedValue;
            hidden.value = selectedValue;
        });

        function openEditModal(id, vendor, modelName, portCount, notes) {
            document.getElementById('editVendor').value = vendor;
            document.getElementById('editModelName').value = modelName;
            document.getElementById('editPortCount').value = portCount;
            document.getElementById('editNotes').value = notes;
            
            var editModal = new bootstrap.Modal(document.getElementById('editModelModal'));
            editModal.show();
        }

        $(document).ready(function() {
            // Handle edit button click
            $('.edit-port-btn').click(function() {
                const port = JSON.parse($(this).attr('data-port'));
                const modelId = $(this).data('model-id');
                const form = $('#editPortForm');
                
                // Update form action with both model and port IDs
                form.attr('action', `/models/${modelId}/ports/${port.id}`);
                
                $('#edit_port_number').val(port.port_number);
                $('#edit_port_name').val(port.port_name);
                $('#edit_port_type').val(port.port_type);
                $('#edit_speed').val(port.speed);
                $('#edit_medium').val(port.medium);
                $('#edit_description').val(port.description);
                
                $('#editPortModal').modal('show');
            });

            // Handle add port form submission
            $('#addPortForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#addPortModal').modal('hide');
                        showNotification();
                        setTimeout(() => location.reload(), 1500);
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseJSON.message);
                    }
                });
            });

            // Handle edit port form submission
            $('#editPortForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#editPortModal').modal('hide');
                        showNotification();
                        setTimeout(() => location.reload(), 1500);
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseJSON.message);
                    }
                });
            });

            // Handle delete port
            $('.delete-port-form').on('submit', function(e) {
                e.preventDefault();
                if (confirm('Are you sure you want to delete this port?')) {
                    $.ajax({
                        url: $(this).attr('action'),
                        method: 'DELETE',
                        data: $(this).serialize(),
                        success: function() {
                            showNotification();
                            setTimeout(() => location.reload(), 1500);
                        },
                        error: function(xhr) {
                            alert('Error: ' + xhr.responseJSON.message);
                        }
                    });
                }
            });

            // Handle edit model form submission
            $('#editModelModal form').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#editModelModal').modal('hide');
                        showNotification();
                        setTimeout(() => location.reload(), 1500);
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseJSON.message);
                    }
                });
            });

            // Handle add model form submission
            $('#addModelModal form').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: $(this).attr('action'),
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#addModelModal').modal('hide');
                        showNotification();
                        setTimeout(() => location.reload(), 1500);
                    },
                    error: function(xhr) {
                        alert('Error: ' + xhr.responseJSON.message);
                    }
                });
            });
        });

        // Function to show notification
        function showNotification() {
            const notification = document.getElementById('notification');
            notification.classList.remove('notification-hidden');
            notification.classList.add('notification-show');
            
            // Hide after 3 seconds
            setTimeout(() => {
                notification.classList.remove('notification-show');
                notification.classList.add('notification-hidden');
            }, 3000);
        }
    </script>
</body>
</html>