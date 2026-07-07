<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Interfaces for {{ $switch->hostname }} | InfraNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user" content="{{ Auth::user()->username }}">
    <link href="{{ asset('css/interface.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Notification Container -->
    <div id="notification" class="notification-hidden">
        <div class="notification-content">
            <i class="bi bi-check-circle-fill text-success me-2"></i>
            <span id="notification-message">Updated successfully</span>
        </div>
    </div>

    <!-- Header Section -->
    <div class="container-fluid py-4 px-4 bg-light border-bottom">
        <div>
            <h1 class="page-title mb-1">
                <i class="bi bi-ethernet"></i> Interfaces for {{ $switch->hostname }}
            </h1>
            <p class="subtitle text-muted mb-0">Manage and configure network interfaces for this switch</p>
        </div>
    </div>

    <div class="container-fluid py-4 px-4">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="row">
            <!-- Port Configuration Card -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Interface Configuration</h5>
                        <div class="search-container">
                            <i class="bi bi-search search-icon"></i>
                            <input type="text" class="form-control form-control-sm" placeholder="Search interfaces..." id="interfaceSearch">
                        </div>
                    </div>
                    
                    <div class="card-body p-0">
                        @if($interfaces->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Port</th>
                                            <th>Name</th>
                                            <th>Type</th>
                                            <th>Speed</th>
                                            <th>Description</th>
                                            <th>VLANs</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($interfaces as $interface)
                                            @php
                                                $isInLag = in_array($interface->id, $usedInterfaceIds);
                                            @endphp
                                            <tr @if($isInLag) class="table-secondary" @endif>
                                                <td>
                                                    <strong>{{ $interface->port_number }}</strong>
                                                    @if($isInLag)
                                                        <span class="badge bg-info ms-2" title="This interface is part of a LAG group">
                                                            <i class="bi bi-link-45deg"></i> LAG
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>{{ $interface->port_name ?? '' }}</td>
                                                <td>
                                                    <span class="badge 
                                                        @if($interface->port_type === 'access') badge-access
                                                        @elseif($interface->port_type === 'trunk') badge-trunk
                                                        @elseif($interface->port_type === 'uplink') badge-uplink
                                                        @else bg-secondary @endif">
                                                        {{ $interface->port_type ? ucfirst($interface->port_type) : '' }}
                                                    </span>
                                                </td>
                                                <td>{{ $interface->speed ?? '' }}</td>
                                                <td>{{ $interface->description ?? '' }}</td>
                                                <td>
                                                    @if($interface->port_type === 'trunk')
                                                        @if($interface->trunk_allowed_vlans)
                                                            {{ $interface->trunk_allowed_vlans }}
                                                        @else
                                                            All VLANs
                                                        @endif
                                                    @elseif($interface->port_type === 'access' && $interface->vlans->count() > 0)
                                                        {{ $interface->vlans->first()->vlan_id }} ({{ $interface->vlans->first()->name }})
                                                    @else
                                                        
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($interface->is_shutdown)
                                                        <span class="badge badge-down">
                                                            <span class="status-indicator status-down"></span> Down
                                                        </span>
                                                    @else
                                                        <span class="badge badge-up">
                                                            <span class="status-indicator status-up"></span> Up
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex gap-2">
                                                        <button class="action-btn btn btn-sm btn-outline-primary edit-interface-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#editInterfaceModal"
                                                            data-id="{{ $interface->id }}"
                                                            data-port-number="{{ $interface->port_number }}"
                                                            data-port-name="{{ $interface->port_name }}"
                                                            data-port-type="{{ $interface->port_type }}"
                                                            data-speed="{{ $interface->speed }}"
                                                            data-description="{{ $interface->description }}"
                                                            data-trunk-allowed-vlans="{{ $interface->trunk_allowed_vlans }}"
                                                            data-is-shutdown="{{ $interface->is_shutdown }}"
                                                            data-project-id="{{ $switch->project_id }}"
                                                            data-switch-id="{{ $switch->id }}">
                                                            <i class="bi bi-pencil"></i>
                                                        </button>
                                                        
                                                        <button class="action-btn btn btn-sm btn-outline-primary assign-vlan-btn"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#assignVlanModal"
                                                            data-id="{{ $interface->id }}"
                                                            data-port-number="{{ $interface->port_number }}"
                                                            data-port-name="{{ $interface->port_name }}"
                                                            data-port-type="{{ $interface->port_type }}"
                                                            data-assigned-vlans="{{ json_encode($interface->vlans->pluck('id')->toArray()) }}"
                                                            data-lag-id="{{ $interface->lag_id ?? '' }}"
                                                            data-lag-name="{{ $interface->lagInterface->port_name ?? '' }}"
                                                            @if($isInLag) disabled title="Cannot assign VLANs to LAG members" @endif>
                                                            <i class="bi bi-tag"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state">
                                <i class="bi bi-ethernet"></i>
                                <h5>No interfaces configured</h5>
                                <p>Get started by adding your first network interface</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions and Summary Column -->
            <div class="col-lg-4">
                <!-- Quick Actions Card -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('projects.switches.index', $switch->project_id) }}" class="btn btn-outline-primary w-100 mb-2">
                            <i class="bi bi-arrow-left me-2"></i> Back to Switches
                        </a>
                    </div>
                </div>
                
                <!-- Port Summary Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Port Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="fw-bold">Total Ports</h6>
                            <p class="text-muted">{{ $interfaces->count() }}</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="fw-bold">Active Ports</h6>
                            <p class="text-muted">{{ $interfaces->where('is_shutdown', false)->count() }}</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="fw-bold">Shutdown Ports</h6>
                            <p class="text-muted">{{ $interfaces->where('is_shutdown', true)->count() }}</p>
                        </div>
                        <div class="mb-3">
                            <h6 class="fw-bold">LAG Ports</h6>
                            <p class="text-muted">{{ count($usedInterfaceIds) }}</p>
                        </div>
                        <div>
                            <h6 class="fw-bold">Port Types</h6>
                            <ul class="list-unstyled text-muted">
                                <li>Access: {{ $interfaces->where('port_type', 'access')->count() }}</li>
                                <li>Trunk: {{ $interfaces->where('port_type', 'trunk')->count() }}</li>
                                <li>Uplink: {{ $interfaces->where('port_type', 'uplink')->count() }}</li>
                                <li>Hybrid: {{ $interfaces->where('port_type', 'hybrid')->count() }}</li>
                                <li>None: {{ $interfaces->where('port_type', null)->count() }}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

   <!-- Edit Interface Modal -->
<div class="modal fade" id="editInterfaceModal" tabindex="-1" aria-labelledby="editInterfaceModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" id="editInterfaceForm" class="modal-content border-0 shadow-lg">
            @csrf
            @method('PUT')
            <div class="modal-header text-white" style="background-color: #6f42c1;">
                <h5 class="modal-title fs-5 fw-semibold">
                    <i class="bi bi-pencil-square me-2"></i>Edit Interface
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4" style="background-color: #f8f9fa;">
                @if ($errors->any() && session('form') === 'edit'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <div>
                            <strong>Validation errors occurred:</strong>
                            <ul class="mt-2 mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <input type="hidden" name="interface_id" id="edit-interface-id">

                <div class="row g-3">
                    <!-- Basic Information Section -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="edit-port-number" class="form-label fw-medium">Port Number</label>
                            <input type="text" name="port_number" id="edit-port-number" class="form-control" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="edit-port-name" class="form-label fw-medium">Port Name</label>
                            <input type="text" name="port_name" id="edit-port-name" class="form-control" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="edit-description" class="form-label fw-medium">Description</label>
                            <textarea name="description" id="edit-description" class="form-control" rows="2"></textarea>
                        </div>
                    </div>

                    <!-- Configuration Section -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="edit-port-type" class="form-label fw-medium">Port Type</label>
                            <select name="port_type" id="edit-port-type" class="form-select">
                                <option value="">None</option>
                                <option value="access">Access</option>
                                <option value="trunk">Trunk</option>
                                <option value="uplink">Uplink</option>
                                <option value="hybrid">Hybrid</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit-speed" class="form-label fw-medium">Speed</label>
                            <select name="speed" id="edit-speed" class="form-select">
                                <option value="">Auto-negotiate</option>
                                <option value="10Mbps">10 Mbps</option>
                                <option value="100Mbps">100 Mbps</option>
                                <option value="1Gbps">1 Gbps</option>
                                <option value="10Gbps">10 Gbps</option>
                                <option value="40Gbps">40 Gbps</option>
                                <option value="100Gbps">100 Gbps</option>
                                <option value="others">Others</option>
                            </select>
                        </div>

                        <div class="mb-3" id="edit-trunk-vlans-container" style="display: none;">
                            <label for="edit-trunk-allowed-vlans" class="form-label fw-medium">Trunk Allowed VLANs</label>
                            <input type="text" name="trunk_allowed_vlans" id="edit-trunk-allowed-vlans" class="form-control" 
                                   placeholder="e.g., 10,20,30-50">
                            <small class="text-muted">Comma-separated list or ranges (e.g., 10,20,30-50). Leave empty to allow all VLANs.</small>
                        </div>

                        <div class="form-check form-switch ps-0">
                            <div class="d-flex align-items-center">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="is_shutdown" id="edit-is-shutdown" value="1">
                                <label class="form-check-label fw-medium" for="edit-is-shutdown">Shutdown Interface</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer border-top-0" style="background-color: #f8f9fa;">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Cancel
                </button>
                <button type="submit" class="btn px-4" style="background-color: #6f42c1; color: white;">
                    <i class="bi bi-save me-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Assign VLAN Modal -->
<div class="modal fade" id="assignVlanModal" tabindex="-1" aria-labelledby="assignVlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header text-white" style="background-color: #3730a3;">
                <h5 class="modal-title fs-5 fw-semibold" id="assignVlanModalLabel">
                    <i class="bi bi-tag me-2"></i> Assign VLANs
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="background-color: #f8f9fa;">
                <div id="vlanManagementContent">
                    <div id="lag-member-info" style="display: none;">
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <span id="lag-member-message"></span>
                        </div>
                    </div>
                    <div id="vlan-assignment-warning" class="alert alert-warning mb-3" style="display: none;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <span>You must unassign current VLANs before assigning new ones.</span>
                    </div>
                    <div id="access-port-warning" class="alert alert-info mb-3" style="display: none;">
                        <i class="bi bi-info-circle me-2"></i>
                        <span>Access ports can only have one VLAN assigned. Uncheck the current VLAN to assign a different one.</span>
                    </div>
                    <div class="mb-3">
                        <h6 id="interface-title" class="mb-3 fw-semibold"></h6>
                        <div id="vlan-selection-container">
                            <label class="form-label fw-medium">Select VLANs to Assign:</label>
                            <div class="vlan-selection-container">
                                @foreach($vlans as $vlan)
                                <div class="form-check">
                                    <input class="form-check-input vlan-checkbox" type="checkbox" 
                                           name="vlans[]" value="{{ $vlan->id }}" id="vlan-{{ $vlan->id }}">
                                    <label class="form-check-label" for="vlan-{{ $vlan->id }}">
                                        VLAN {{ $vlan->vlan_id }} ({{ $vlan->name }})
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0" style="background-color: #f8f9fa;">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1"></i> Close
                </button>
                <button type="button" id="saveVlanAssignments" class="btn px-4" style="background-color: #3730a3; color: white;">
                    <i class="bi bi-save me-1"></i> Save Assignments
                </button>
            </div>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Show/hide trunk VLANs field based on port type selection
        function toggleTrunkVlansField(portType, prefix) {
            const container = document.getElementById(`${prefix}-trunk-vlans-container`);
            if (portType === 'trunk') {
                container.style.display = 'block';
            } else {
                container.style.display = 'none';
            }
        }

        // Edit interface modal port type change
        document.getElementById('edit-port-type')?.addEventListener('change', function() {
            toggleTrunkVlansField(this.value, 'edit');
        });

        // Edit button click handler: populate edit modal form fields
        document.querySelectorAll('.edit-interface-btn').forEach(button => {
            button.addEventListener('click', () => {
                const interfaceId = button.getAttribute('data-id');
                const form = document.getElementById('editInterfaceForm');
                form.action = `/projects/${button.getAttribute('data-project-id')}/switches/${button.getAttribute('data-switch-id')}/interfaces/${interfaceId}`;

                // Populate fields
                document.getElementById('edit-interface-id').value = interfaceId;
                document.getElementById('edit-port-number').value = button.getAttribute('data-port-number');
                document.getElementById('edit-port-name').value = button.getAttribute('data-port-name') || '';
                document.getElementById('edit-port-type').value = button.getAttribute('data-port-type') || '';
                document.getElementById('edit-speed').value = button.getAttribute('data-speed') || '';
                document.getElementById('edit-description').value = button.getAttribute('data-description') || '';
                document.getElementById('edit-trunk-allowed-vlans').value = button.getAttribute('data-trunk-allowed-vlans') || '';
                document.getElementById('edit-is-shutdown').checked = button.getAttribute('data-is-shutdown') === '1';

                // Show/hide trunk VLANs field
                toggleTrunkVlansField(button.getAttribute('data-port-type'), 'edit');
            });
        });

        // Assign VLAN button click handler
        document.querySelectorAll('.assign-vlan-btn').forEach(button => {
            button.addEventListener('click', function () {
                const interfaceId = this.getAttribute('data-id');
                const portNumber = this.getAttribute('data-port-number');
                const portName = this.getAttribute('data-port-name');
                const portType = this.getAttribute('data-port-type');
                const assignedVlans = JSON.parse(this.getAttribute('data-assigned-vlans') || '[]');
                const lagId = this.getAttribute('data-lag-id');
                const lagName = this.getAttribute('data-lag-name');

                // Update modal title
                document.getElementById('interface-title').textContent = 
                    `Interface ${portNumber}${portName ? ` (${portName})` : ''}`;

                // Handle LAG members
                const vlanCheckboxes = document.querySelectorAll('.vlan-checkbox');
                const saveButton = document.getElementById('saveVlanAssignments');
                const vlanSelectionContainer = document.getElementById('vlan-selection-container');
                const lagMemberInfo = document.getElementById('lag-member-info');
                const vlanWarning = document.getElementById('vlan-assignment-warning');
                const accessWarning = document.getElementById('access-port-warning');

                // Reset all warnings
                vlanWarning.style.display = 'none';
                accessWarning.style.display = 'none';

                if (lagId) {
                    // Interface is part of a LAG group - hide VLAN selection
                    vlanSelectionContainer.style.display = 'none';
                    lagMemberInfo.style.display = 'block';

                    const lagDetails = lagName ? 
                        `LAG group ${lagId} (${lagName})` : 
                        `LAG group ${lagId}`;

                    document.getElementById('lag-member-message').textContent = 
                        `This port is part of ${lagDetails}. VLANs must be configured on the LAG interface.`;

                    saveButton.style.display = 'none';
                } else {
                    // Regular interface
                    vlanSelectionContainer.style.display = 'block';
                    lagMemberInfo.style.display = 'none';
                    saveButton.style.display = 'block';

                    // Reset all checkboxes
                    vlanCheckboxes.forEach(checkbox => {
                        checkbox.checked = assignedVlans.includes(parseInt(checkbox.value));
                        checkbox.disabled = assignedVlans.length > 0 && !assignedVlans.includes(parseInt(checkbox.value));
                    });

                    // Show warning if interface has VLANs assigned
                    if (assignedVlans.length > 0) {
                        vlanWarning.style.display = 'block';
                    }

                    // Special handling for access ports
                    if (portType === 'access') {
                        accessWarning.style.display = 'block';
                    }

                    // Add event listeners to checkboxes
                    vlanCheckboxes.forEach(checkbox => {
                        checkbox.addEventListener('change', function() {
                            if (portType === 'access') {
                                // For access ports, only allow one VLAN at a time
                                if (this.checked) {
                                    // Uncheck all other checkboxes
                                    vlanCheckboxes.forEach(cb => {
                                        if (cb !== checkbox) {
                                            cb.checked = false;
                                        }
                                    });
                                }
                            } else {
                                // For other port types
                                if (assignedVlans.includes(parseInt(this.value))) {
                                    // If unchecking an assigned VLAN, enable all other checkboxes
                                    if (!this.checked) {
                                        vlanCheckboxes.forEach(cb => {
                                            cb.disabled = false;
                                        });
                                        vlanWarning.style.display = 'none';
                                    } else {
                                        // If re-checking, disable all other checkboxes
                                        vlanCheckboxes.forEach(cb => {
                                            if (cb !== checkbox && !assignedVlans.includes(parseInt(cb.value))) {
                                                cb.disabled = true;
                                            }
                                        });
                                        vlanWarning.style.display = 'block';
                                    }
                                }
                            }
                        });
                    });
                }

                // Store interface ID
                document.getElementById('assignVlanModal').setAttribute('data-interface-id', interfaceId);
            });
        });

        // Save VLAN assignments
        document.getElementById('saveVlanAssignments')?.addEventListener('click', function() {
            const interfaceId = document.getElementById('assignVlanModal').getAttribute('data-interface-id');
            const selectedVlans = Array.from(document.querySelectorAll('.vlan-checkbox:checked'))
                .map(checkbox => checkbox.value);

            fetch(`/interfaces/${interfaceId}/vlans`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ vlans: selectedVlans })
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showNotification(data.message);
                    const modal = bootstrap.Modal.getInstance(document.getElementById('assignVlanModal'));
                    if (modal) modal.hide();

                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showNotification(data.message || 'Failed to update VLAN assignments', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                const message = error.message || 'An error occurred while saving VLAN assignments';
                showNotification(message, 'error');
            });
        });

        // Interface search functionality
        const interfaceSearch = document.getElementById('interfaceSearch');
        if (interfaceSearch) {
            interfaceSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }

        // If validation errors from add form exist, open add modal on page load
        @if ($errors->any() && session('form') == 'add')
            const addModal = new bootstrap.Modal(document.getElementById('addInterfaceModal'));
            addModal.show();
        @endif

        // If validation errors from edit form exist, open edit modal on page load
        @if ($errors->any() && session('form') == 'edit')
            const editModalInstance = new bootstrap.Modal(document.getElementById('editInterfaceModal'));
            editModalInstance.show();
        @endif
    });

    // Notification functions
    function showNotification(message = 'Updated successfully', type = 'success') {
        const notification = document.getElementById('notification');
        const notificationMessage = document.getElementById('notification-message');
        
        notificationMessage.textContent = message;
        
        // Update styles based on type
        const content = notification.querySelector('.notification-content');
        content.style.borderLeftColor = type === 'success' ? '#10b981' : '#ef4444';
        
        const icon = notification.querySelector('i');
        icon.className = type === 'success' ? 'bi bi-check-circle-fill text-success me-2' : 'bi bi-exclamation-circle-fill text-danger me-2';
        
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