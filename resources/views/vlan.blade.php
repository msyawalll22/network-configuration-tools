<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>VLAN Management | InfraNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user" content="{{ Auth::user()->username ?? '' }}">
    <link href="{{ asset('css/vlans.css') }}" rel="stylesheet">
    <style>
        /* Notification styles */
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1100;
            width: 350px;
        }
        
        .notification {
            position: relative;
            padding: 15px 20px;
            margin-bottom: 10px;
            border-radius: 4px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
        }
        
        .notification.show {
            opacity: 1;
            transform: translateX(0);
        }
        
        .notification.success {
            background-color: #28a745;
        }
        
        .notification.error {
            background-color: #dc3545;
        }
        
        .notification.warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        .notification i {
            margin-right: 10px;
        }
        
        .notification-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: transparent;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 16px;
        }

        /* Disabled button styles */
        .disabled-btn {
            opacity: 0.65;
            pointer-events: none;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
<!-- Notification Container -->
<div class="notification-container" id="notificationContainer"></div>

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
                    <a class="nav-link" href="{{ route('models.index') }}">
                        <i class="bi bi-hdd"></i>
                        <span>Models</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('locations.index') }}">
                        <i class="bi bi-geo-alt"></i>
                        <span>Locations</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('vlans.index') }}">
                        <i class="bi bi-ethernet"></i>
                        <span>VLANs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('link_aggregations.index') }}">
                        <i class="bi bi-link-45deg"></i>
                        <span>LAGs</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('routing-entries.index') }}">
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
        <div class="header">
            <div>
                <h1 class="page-title">
                    <i class="bi bi-ethernet"></i> VLAN Management
                </h1>
                <p class="text-muted mb-0">Manage your network VLANs</p>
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
        
        <!-- VLANs Table Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">All VLANs</h5>
                <div class="d-flex align-items-center">
                    <div class="input-group input-group-sm me-3" style="max-width: 200px;">
                        <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control form-control-sm" placeholder="Search...">
                    </div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#vlanModal" onclick="openAddModal()">
                        <i class="bi bi-plus-lg me-1"></i> Add VLAN
                    </button>
                </div>
            </div>
            
            <div class="card-body">
                @if($vlans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>VLAN ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Membership</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($vlans as $vlan)
                                <tr>
                                    <td>{{ $vlan->vlan_id }}</td>
                                    <td>{{ $vlan->name }}</td>
                                    <td class="text-muted">{{ $vlan->notes ?: '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $vlan->membership === 'static' ? 'primary' : 'info' }}">
                                            {{ ucfirst($vlan->membership) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" 
                                                    data-bs-toggle="dropdown" aria-expanded="false"
                                                    data-bs-boundary="viewport">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <button class="dropdown-item" 
                                                        onclick="openEditModal({{ $vlan->id }}, '{{ $vlan->vlan_id }}', '{{ addslashes($vlan->name) }}', '{{ addslashes($vlan->notes) }}', '{{ $vlan->membership }}')">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </button>
                                                </li>
                                                <li>
                                                    <button class="dropdown-item text-danger" 
                                                        onclick="confirmDelete({{ $vlan->id }}, '{{ addslashes($vlan->name) }}')">
                                                        <i class="bi bi-trash"></i> Delete
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($vlans->hasPages())
                    <div class="p-3 border-top">
                        {{ $vlans->links() }}
                    </div>
                    @endif
                @else
                    <div class="empty-state">
                        <i class="bi bi-ethernet"></i>
                        <h5 class="mt-3">No VLANs found</h5>
                        <p class="text-muted">Get started by creating your first VLAN</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit VLAN Modal -->
<div class="modal fade" id="vlanModal" tabindex="-1" aria-labelledby="vlanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="vlanForm" method="POST" action="">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="vlanModalLabel">Add New VLAN</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="vlan_id" class="form-label">VLAN ID</label>
                                <input type="number" class="form-control" id="vlan_id" name="vlan_id" 
                                       placeholder="e.g., 100" min="1" max="4094" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">VLAN Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       placeholder="e.g., Marketing" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Description</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2"
                                  placeholder="Optional description or notes"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="membership" class="form-label">Membership Type</label>
                        <select class="form-select" id="membership" name="membership" required>
                            <option value="static">Static</option>
                            <option value="dynamic">Dynamic</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="modalSaveBtn">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        <span class="btn-text">Save VLAN</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete VLAN</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete VLAN <strong id="deleteVlanName"></strong>?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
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

const baseUrl = "{{ url('vlans') }}";
const routes = {
    store: "{{ route('vlans.store') }}",
    update: (id) => `${baseUrl}/${id}`,
    destroy: (id) => `${baseUrl}/${id}`
};

function openAddModal() {
    document.getElementById('vlanModalLabel').textContent = 'Add New VLAN';
    document.getElementById('vlanForm').action = routes.store;
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('vlan_id').value = '';
    document.getElementById('name').value = '';
    document.getElementById('notes').value = '';
    document.getElementById('membership').value = 'static';
}

function openEditModal(id, vlanId, name, notes, membership) {
    document.getElementById('vlanModalLabel').textContent = 'Edit VLAN';
    document.getElementById('vlanForm').action = routes.update(id);
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('vlan_id').value = vlanId;
    document.getElementById('name').value = name;
    document.getElementById('notes').value = notes || '';
    document.getElementById('membership').value = membership;

    var vlanModal = new bootstrap.Modal(document.getElementById('vlanModal'));
    vlanModal.show();
}

function confirmDelete(id, name) {
    document.getElementById('deleteVlanName').textContent = name;
    document.getElementById('deleteForm').action = routes.destroy(id);
    
    var deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}

document.addEventListener('DOMContentLoaded', function() {
    // Handle form submission loading state
    document.getElementById('vlanForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('modalSaveBtn');
        if (btn) {
            btn.querySelector('.btn-text').textContent = 'Saving...';
            btn.querySelector('.spinner-border').classList.remove('d-none');
            btn.disabled = true;
        }
    });

    // Handle successful form submissions
    @if(session('success'))
        showNotification('{{ session('success') }}');
    @endif

    // Handle errors
    @if ($errors->any())
        showNotification('Please check the form for errors', 'error');
    @endif

    // Initialize dropdowns with boundary to viewport
    document.querySelectorAll('.dropdown-toggle').forEach(el => {
        new bootstrap.Dropdown(el, {
            boundary: 'viewport',
            popperConfig: {
                strategy: 'fixed'
            }
        });
    });
});
</script>
</body>
</html>