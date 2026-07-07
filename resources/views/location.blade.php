<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Locations | InfraNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user" content="{{ Auth::user()->username ?? '' }}">
    <link href="{{ asset('css/location.css') }}" rel="stylesheet">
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

        /* Added spacing adjustments */
        .location-info-card {
            margin-bottom: 1.5rem;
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
                    <a class="nav-link active" href="{{ route('locations.index') }}">
                        <i class="bi bi-geo-alt"></i>
                        <span>Locations</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('vlans.index') }}">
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
                    <i class="bi bi-geo-alt"></i> Locations
                </h1>
                <p class="text-muted mb-0">Manage your network locations</p>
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
        
        <!-- Locations Table Card -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">All Locations</h5>
                <div class="d-flex align-items-center">
                    <div class="input-group input-group-sm me-3" style="max-width: 200px;">
                        <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control form-control-sm" placeholder="Search...">
                    </div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#locationModal">
                        <i class="bi bi-plus-lg me-1"></i> Add Location
                    </button>
                </div>
            </div>
            
            <div class="card-body">
                @if($locations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Site Name</th>
                                    <th>Building</th>
                                    <th>Floor</th>
                                    <th>Room</th>
                                    <th>Address</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($locations as $location)
                                <tr>
                                    <td>{{ $location->site_name }}</td>
                                    <td>{{ $location->building_name }}</td>
                                    <td>{{ $location->floor }}</td>
                                    <td>{{ $location->room }}</td>
                                    <td>{{ Str::limit($location->address, 30) }}</td>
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
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#editLocationModal"
                                                        data-id="{{ $location->id }}"
                                                        data-site_name="{{ $location->site_name }}"
                                                        data-building_name="{{ $location->building_name }}"
                                                        data-floor="{{ $location->floor }}"
                                                        data-room="{{ $location->room }}"
                                                        data-address="{{ $location->address }}">
                                                        <i class="bi bi-pencil"></i> Edit
                                                    </button>
                                                </li>
                                                <li>
                                                    <form action="{{ route('locations.destroy', $location->id) }}" method="POST" onsubmit="return confirm('Delete this location?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="dropdown-item text-danger" type="submit">
                                                            <i class="bi bi-trash"></i> Delete
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($locations->hasPages())
                    <div class="p-3 border-top">
                        {{ $locations->links() }}
                    </div>
                    @endif
                @else
                    <div class="empty-state">
                        <i class="bi bi-geo-alt"></i>
                        <h5 class="mt-3">No locations found</h5>
                        <p class="text-muted">Get started by creating your first location</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Location Modal -->
<div class="modal fade" id="locationModal" tabindex="-1" aria-labelledby="locationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="locationForm" method="POST" action="{{ route('locations.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="site_name" class="form-label">Site Name</label>
                                <input type="text" class="form-control" id="site_name" name="site_name" required>
                            </div>

                            <div class="mb-3">
                                <label for="building_name" class="form-label">Building Name</label>
                                <input type="text" class="form-control" id="building_name" name="building_name" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="floor" class="form-label">Floor</label>
                                <input type="text" class="form-control" id="floor" name="floor" required>
                            </div>

                            <div class="mb-3">
                                <label for="room" class="form-label">Room</label>
                                <input type="text" class="form-control" id="room" name="room" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="modalSaveBtn">
                        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                        <span class="btn-text">Save Location</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Location Modal -->
<div class="modal fade" id="editLocationModal" tabindex="-1" aria-labelledby="editLocationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="editLocationForm">
            @csrf
            @method('PUT')
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Location</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_site_name" class="form-label">Site Name</label>
                                <input type="text" id="edit_site_name" name="site_name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="edit_building_name" class="form-label">Building Name</label>
                                <input type="text" id="edit_building_name" name="building_name" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="edit_floor" class="form-label">Floor</label>
                                <input type="text" id="edit_floor" name="floor" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="edit_room" class="form-label">Room</label>
                                <input type="text" id="edit_room" name="room" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_address" class="form-label">Address</label>
                        <textarea id="edit_address" name="address" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Update Location
                    </button>
                </div>
            </div>
        </form>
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

document.addEventListener('DOMContentLoaded', function() {
    // Handle form submission loading state
    document.getElementById('locationForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('modalSaveBtn');
        if (btn) {
            btn.querySelector('.btn-text').textContent = 'Saving...';
            btn.querySelector('.spinner-border').classList.remove('d-none');
            btn.disabled = true;
        }
    });

    // Handle edit button clicks
    const editButtons = document.querySelectorAll('[data-bs-target="#editLocationModal"]');
    
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Get the data attributes from the button
            const id = this.getAttribute('data-id');
            const siteName = this.getAttribute('data-site_name');
            const buildingName = this.getAttribute('data-building_name');
            const floor = this.getAttribute('data-floor');
            const room = this.getAttribute('data-room');
            const address = this.getAttribute('data-address');
            
            // Set the form action URL with the location ID
            document.getElementById('editLocationForm').action = `/locations/${id}`;
            
            // Populate the form fields
            document.getElementById('edit_site_name').value = siteName;
            document.getElementById('edit_building_name').value = buildingName;
            document.getElementById('edit_floor').value = floor;
            document.getElementById('edit_room').value = room;
            document.getElementById('edit_address').value = address;
        });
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