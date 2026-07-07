<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ isset($project) ? 'Project Details' : 'Projects' }} | InfraNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="current-user" content="{{ Auth::user()->username }}">
    <meta name="user-role" content="{{ $userRole ?? '' }}">
    <link href="{{ asset('css/projects.css') }}" rel="stylesheet">
    <style>
        .btn-viewer {
            opacity: 0.65;
            pointer-events: none;
            cursor: not-allowed;
        }
        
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
        .project-info-card {
            margin-bottom: 1.5rem;
        }

        .team-members-card {
            margin-top: 1.5rem;
        }

        .member-avatar {
            margin-right: 1rem;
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
                    <a class="nav-link active" href="{{ route('projects.index') }}">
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
        @if(isset($project))
            <!-- Project Details View -->
            <div class="header">
                <div>
                    <h1 class="page-title">
                        <i class="bi bi-folder"></i> {{ $project->name }}
                    </h1>
                    <p class="text-muted mb-0">Project details and team members</p>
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
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="card project-info-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Project Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <h6 class="fw-bold">Description</h6>
                                <p class="text-muted">{{ $project->description ?? 'No description provided' }}</p>
                            </div>
                            
                            <div class="mb-4">
                                <h6 class="fw-bold">Created</h6>
                                <p class="text-muted">{{ $project->created_at->format('M d, Y') }}</p>
                            </div>
                            
                            <div>
                                <h6 class="fw-bold">Last Updated</h6>
                                <p class="text-muted">{{ $project->updated_at->format('M d, Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="card project-info-card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <a href="{{ url('projects/' . $project->id . '/switches') }}" 
                               class="btn btn-outline-primary w-100 mb-2 @if($userRole === 'viewer') disabled-btn @endif">
                                <i class="bi bi-router me-2"></i> Switches
                            </a>
                            @if($userRole === 'owner')
                                <button class="btn btn-outline-danger w-100 mb-2" data-bs-toggle="modal" data-bs-target="#deleteProjectModal">
                                    <i class="bi bi-trash me-2"></i> Delete Project
                                </button>
                            @else
                                <button class="btn btn-outline-danger w-100 mb-2 disabled-btn">
                                    <i class="bi bi-trash me-2"></i> Delete Project
                                </button>
                            @endif
                            
                            @if(in_array($userRole, ['owner', 'editor']))
                                <button class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#updateProjectModal">
                                    <i class="bi bi-pencil me-2"></i> Update Project
                                </button>
                            @else
                                <button class="btn btn-outline-secondary w-100 disabled-btn">
                                    <i class="bi bi-pencil me-2"></i> Update Project
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Delete Project Modal -->
            @if($userRole === 'owner')
            <div class="modal fade" id="deleteProjectModal" tabindex="-1" aria-labelledby="deleteProjectModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="deleteProjectModalLabel">Confirm Deletion</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p>Are you sure you want to delete this project? This action cannot be undone.</p>
                            <p class="fw-bold">Project: {{ $project->name }}</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <form id="deleteProjectForm" action="{{ route('projects.destroy', $project->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" id="deleteProjectBtn">
                                    <i class="bi bi-trash me-1"></i> Delete Project
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Update Project Modal -->
            @if(in_array($userRole, ['owner', 'editor']))
            <div class="modal fade" id="updateProjectModal" tabindex="-1" aria-labelledby="updateProjectModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form class="modal-content" method="POST" action="{{ route('projects.update', $project->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="updateProjectModalLabel">Update Project</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="projectName" class="form-label">Project Name</label>
                                <input type="text" class="form-control" id="projectName" name="name" value="{{ $project->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="projectDescription" class="form-label">Description</label>
                                <textarea class="form-control" id="projectDescription" name="description" rows="3">{{ $project->description }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif
            
       <div class="card team-members-card">
    <div class="card-header">
        <h5 class="card-title mb-0">Team Members</h5>
    </div>

    <div class="card-body">
        <div class="list-group list-group-flush">
            <!-- Owner -->
            <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center">
                    @php
                        $owner = $project->owner;
                        $ownerName = $owner->username ?? $owner->name;
                        $ownerInitials = strtoupper(substr($ownerName, 0, 3));
                    @endphp
                    <div class="avatar me-3 bg-primary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center"
                         style="width: 40px; height: 40px;">
                        {{ $ownerInitials }}
                    </div>
                    <div>
                        <h6 class="mb-0">{{ $ownerName }}</h6>
                        <small class="text-muted">{{ $owner->email }}</small>
                    </div>
                </div>
                <span class="badge bg-primary">Owner</span>
            </div>

            <!-- Members (excluding owner) -->
            @foreach ($project->members as $member)
                @unless($member->id === $project->owner->id)
                    @php
                        $memberName = $member->username ?? $member->name;
                        $initials = strtoupper(substr($memberName, 0, 3));
                    @endphp
                    <div class="list-group-item d-flex justify-content-between align-items-center py-3" id="member-{{ $member->id }}">
                        <div class="d-flex align-items-center">
                            <div class="avatar me-3 bg-secondary text-white fw-bold rounded-circle d-flex align-items-center justify-content-center"
                                 style="width: 40px; height: 40px;">
                                {{ $initials }}
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $memberName }}</h6>
                                <small class="text-muted">{{ $member->email }}</small>
                            </div>
                        </div>
                        <div>
                            <span class="badge bg-secondary text-capitalize">{{ $member->pivot->role }}</span>
                            @if(in_array($userRole, ['owner', 'editor']))
                                <button class="btn btn-sm btn-outline-danger ms-2 remove-member-btn"
                                        data-user-id="{{ $member->id }}"
                                        data-project-id="{{ $project->id }}"
                                        data-user-name="{{ $member->name }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                @endunless
            @endforeach
        </div>

        @if(in_array($userRole, ['owner', 'editor']))
            <div class="d-flex justify-content-end mt-3">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTeamMemberModal">
                    <i class="bi bi-plus-lg me-1"></i> Add Team Member
                </button>
            </div>
        @endif
    </div>
</div>


<!-- Add Team Member Modal -->
@if(in_array($userRole, ['owner', 'editor']))
<div class="modal fade" id="addTeamMemberModal" tabindex="-1" aria-labelledby="addTeamMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="assignMemberForm">
            <div class="modal-header">
                <h5 class="modal-title">Add Team Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="adUserDropdown" class="form-label">Select User</label>
                    <select id="adUserDropdown" class="form-select" required>
                        <option value="">Select a user</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="adUserRole" class="form-label">Select Role</label>
                    <select id="adUserRole" class="form-select">
                        <option value="viewer">Viewer</option>
                        <option value="editor">Editor</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary" type="submit">
                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                    <span class="btn-text">Add Member</span>
                </button>
            </div>
        </form>
    </div>
</div>


            @endif
            
        @elseif(isset($projects))
            <!-- Projects List View -->
            <div class="header">
                <div>
                    <h1 class="page-title">
                        <i class="bi bi-folder"></i> My Projects
                    </h1>
                    <p class="text-muted mb-0">Manage your network configuration projects</p>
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
            
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">All Projects</h5>
                    <div class="d-flex align-items-center">
                        <div class="input-group input-group-sm me-3" style="max-width: 200px;">
                            <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control form-control-sm" placeholder="Search...">
                        </div>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addProjectModal">
                            <i class="bi bi-plus-lg me-1"></i> Add Project
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                    @if($projects->count() > 0)
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                            @foreach ($projects as $proj)
                                <div class="col">
                                    <div class="card project-card h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <h5 class="card-title mb-0">{{ $proj->name }}</h5>
                                                <span class="badge 
                                                    @if($proj->userRole === 'owner') bg-primary
                                                    @elseif($proj->userRole === 'editor') bg-warning text-dark
                                                    @else bg-secondary @endif">
                                                    {{ ucfirst($proj->userRole) }}
                                                </span>
                                            </div>
                                            
                                            <p class="text-muted mb-3">{{ $proj->description ?? 'No description provided' }}</p>
                                            
                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-muted">{{ $proj->created_at->diffForHumans() }}</small>
                                                <a href="{{ route('projects.show', $proj->id) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye me-1"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="bi bi-folder-x"></i>
                            <h5 class="mt-3">No projects found</h5>
                            <p class="text-muted">Get started by creating your first project</p>
                            
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Add Project Modal -->
            <div class="modal fade" id="addProjectModal" tabindex="-1" aria-labelledby="addProjectModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form class="modal-content" id="createProjectForm">
                        <div class="modal-header">
                            <h5 class="modal-title">Create New Project</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="projectName" class="form-label">Project Name</label>
                                        <input type="text" class="form-control" id="projectName" name="name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="projectDescription" class="form-label">Description</label>
                                        <textarea class="form-control" id="projectDescription" name="description" rows="1"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="mb-3">
                                <label class="form-label">Team Members</label>
                                <div id="teamMembersContainer">
                                    <!-- Dynamic user-role pairs will be added here -->
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addMemberBtn">
                                    <i class="bi bi-plus-lg me-1"></i> Add Team Member
                                </button>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                <span class="btn-text">Create Project</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Template for user-role pair (hidden) -->
            <div id="memberTemplate" class="d-none">
                <div class="member-row mb-3">
                    <div class="row g-2">
                        <div class="col-md-7">
                            <select class="form-select user-select" required>
                                <option value="">Select user</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select role-select" required>
                                <option value="viewer">Viewer</option>
                                <option value="editor">Editor</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger w-100 remove-member">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
        @else
            <!-- No Data View -->
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-exclamation-triangle text-danger" style="font-size: 3rem;"></i>
                    <h5 class="mt-3">No project data available</h5>
                    <p class="text-muted">Please check your connection or permissions</p>
                    <a href="{{ url('projects') }}" class="btn btn-primary mt-3">
                        <i class="bi bi-arrow-left me-1"></i> Back to Projects
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let adUsers = [];
const currentUser = document.querySelector('meta[name="current-user"]').content;
const userRole = document.querySelector('meta[name="user-role"]').content;
let selectedUsers = new Set(); // Track selected users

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

document.addEventListener('DOMContentLoaded', () => {
    // Handle project deletion form submission
    const deleteProjectForm = document.getElementById('deleteProjectForm');
    if (deleteProjectForm) {
        deleteProjectForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('#deleteProjectBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Deleting...';
            
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new FormData(this)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.notification || 'Project deleted successfully');
                    // Close the modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('deleteProjectModal'));
                    modal.hide();
                    // Redirect after a short delay
                    setTimeout(() => {
                        window.location.href = '{{ route("projects.index") }}';
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Failed to delete project');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification(error.message || 'Failed to delete project', 'error');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-trash me-1"></i> Delete Project';
            });
        });
    }

    // Fetch AD users for add team member modal
    const adUserDropdown = document.getElementById('adUserDropdown');
    if (adUserDropdown) {
        fetch('/ad-users')
            .then(res => res.json())
            .then(data => {
                // Filter out current user and existing members
                const existingMembers = Array.from(document.querySelectorAll('.list-group-item h6.mb-0')).map(el => el.textContent.trim());
                
                data.forEach(user => {
                    if (user.username !== currentUser && !existingMembers.includes(user.name)) {
                        const option = document.createElement('option');
                        option.value = user.username;
                        option.textContent = `${user.name} (${user.username})`;
                        adUserDropdown.appendChild(option);
                    }
                });
            })
            .catch(error => {
                console.error('Error fetching AD users:', error);
                showNotification('Failed to load user list', 'error');
            });
    }

    // Handle add team member form submission
    const assignMemberForm = document.getElementById('assignMemberForm');
    if (assignMemberForm) {
        assignMemberForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const username = document.getElementById('adUserDropdown').value;
            const role = document.getElementById('adUserRole').value;
            const projectId = {{ $project->id ?? 'null' }};
            
            if (!username) {
                showNotification('Please select a user', 'error');
                return;
            }
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const spinner = submitBtn.querySelector('.spinner-border');
            const btnText = submitBtn.querySelector('.btn-text');
            
            btnText.textContent = 'Adding...';
            spinner.classList.remove('d-none');
            submitBtn.disabled = true;
            
            try {
                const response = await fetch(`/projects/${projectId}/assign-user`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        username,
                        role 
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Failed to add team member');
                }

                if (data.success) {
                    showNotification(data.message || 'Team member added successfully');
                    
                    // Close the modal
                    const modal = bootstrap.Modal.getInstance(document.getElementById('addTeamMemberModal'));
                    modal.hide();
                    
                    // Update the UI without reloading
                    if (data.user) {
                        const memberList = document.querySelector('.list-group.list-group-flush');
                        const newMember = document.createElement('div');
                        newMember.className = 'list-group-item d-flex justify-content-between align-items-center py-3';
                        newMember.id = `member-${data.user.id}`;
                        newMember.innerHTML = `
                            <div class="d-flex align-items-center">
                                <div class="avatar member-avatar">
                                    ${data.user.name.substring(0, 2).toUpperCase()}
                                </div>
                                <div>
                                    <h6 class="mb-0">${data.user.name}</h6>
                                    <small class="text-muted">${data.user.username}</small>
                                </div>
                            </div>
                            <div>
                                <span class="badge bg-secondary text-capitalize">${data.user.role}</span>
                                <button class="btn btn-sm btn-outline-danger ms-2 remove-member-btn" 
                                        data-user-id="${data.user.id}"
                                        data-project-id="${projectId}"
                                        data-user-name="${data.user.name}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        `;
                        memberList.appendChild(newMember);
                        
                        // Add event listener to the new remove button
                        newMember.querySelector('.remove-member-btn').addEventListener('click', handleRemoveMember);
                    }
                } else {
                    throw new Error(data.message || 'Failed to add team member');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification(error.message || 'An error occurred while adding the team member', 'error');
            } finally {
                btnText.textContent = 'Add Member';
                spinner.classList.add('d-none');
                submitBtn.disabled = false;
            }
        });
    }

    // Fetch AD users for create project form
    fetch('/ad-users')
        .then(res => res.json())
        .then(data => {
            adUsers = data.filter(user => user.username !== currentUser);
            // Add first member row when users are loaded
            addMemberRow();
        })
        .catch(error => {
            console.error('Error fetching AD users:', error);
            // Still add a member row even if fetch fails
            addMemberRow();
        });

    // Add member button click handler
    document.getElementById('addMemberBtn')?.addEventListener('click', addMemberRow);
    
    // Remove member handler
    document.getElementById('teamMembersContainer')?.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-member') || e.target.closest('.remove-member')) {
            e.preventDefault();
            const btn = e.target.classList.contains('remove-member') ? e.target : e.target.closest('.remove-member');
            const userSelect = btn.closest('.member-row').querySelector('.user-select');
            
            // Remove the user from selectedUsers if one was selected
            if (userSelect.value) {
                selectedUsers.delete(userSelect.value);
            }
            
            btn.closest('.member-row').remove();
            
            // If no member rows left, add one back
            if (document.querySelectorAll('.member-row').length === 0) {
                addMemberRow();
            } else {
                updateUserSelects(); // Update other selects to include this user again
            }
        }
    });

    // Create project form submission
    const createForm = document.getElementById('createProjectForm');
    if (createForm) {
        createForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const name = this.name.value;
            const description = this.description.value;
            
            const submitBtn = this.querySelector('button[type="submit"]');
            const spinner = submitBtn.querySelector('.spinner-border');
            const btnText = submitBtn.querySelector('.btn-text');
            
            // Validate at least one team member is selected
            const memberRows = document.querySelectorAll('.member-row');
            let hasValidMembers = false;
            const teamMembers = [];
            
            memberRows.forEach(row => {
                const username = row.querySelector('.user-select').value;
                const role = row.querySelector('.role-select').value;
                if (username && username !== "") { // Make sure it's not the default option
                    hasValidMembers = true;
                    teamMembers.push({ username, role });
                }
            });
            
            if (!hasValidMembers) {
                showNotification('Please add at least one team member', 'error');
                return;
            }
            
            btnText.textContent = 'Creating...';
            spinner.classList.remove('d-none');
            submitBtn.disabled = true;

            fetch('/projects', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ 
                    name, 
                    description, 
                    shared_users: teamMembers 
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showNotification('Project created successfully');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    throw new Error(data.message || 'Failed to create project');
                }
            })
            .catch(err => {
                console.error(err);
                showNotification(err.message || 'Failed to create project', 'error');
            })
            .finally(() => {
                btnText.textContent = 'Create Project';
                spinner.classList.add('d-none');
                submitBtn.disabled = false;
            });
        });
    }

    // Handle team member removal
    function handleRemoveMember(e) {
        const btn = e.target.classList.contains('remove-member-btn') ? e.target : e.target.closest('.remove-member-btn');
        const userId = btn.dataset.userId;
        const projectId = btn.dataset.projectId;
        const userName = btn.dataset.userName;
        
        if (confirm(`Are you sure you want to remove ${userName} from this project?`)) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span>';
            
            fetch(`/projects/${projectId}/members`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ user_id: userId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message || 'Team member removed successfully');
                    // Remove the member from the UI
                    document.getElementById(`member-${userId}`).remove();
                } else {
                    throw new Error(data.message || 'Failed to remove team member');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification(error.message || 'Failed to remove team member', 'error');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-trash"></i>';
            });
        }
    }

    // Add event listeners to all remove buttons
    document.querySelectorAll('.remove-member-btn').forEach(btn => {
        btn.addEventListener('click', handleRemoveMember);
    });
});

function addMemberRow() {
    const container = document.getElementById('teamMembersContainer');
    const template = document.getElementById('memberTemplate');
    
    // Clone the template
    const newRow = template.cloneNode(true);
    newRow.classList.remove('d-none');
    
    // Get the select element
    const userSelect = newRow.querySelector('.user-select');
    const removeBtn = newRow.querySelector('.remove-member');
    
    // If this is the first row, hide the remove button
    if (container.querySelectorAll('.member-row').length === 0) {
        removeBtn.style.display = 'none';
    } else {
        removeBtn.style.display = 'block';
    }
    
    // Clear existing options except the first one
    while (userSelect.options.length > 1) {
        userSelect.remove(1);
    }
    
    // Add AD users to the select, excluding already selected users
    adUsers.forEach(user => {
        if (!selectedUsers.has(user.username)) {
            const option = document.createElement('option');
            option.value = user.username;
            option.textContent = `${user.name} (${user.username})`;
            userSelect.appendChild(option);
        }
    });
    
    // Add change handler to track selected users
    userSelect.addEventListener('change', function() {
        // Remove previous selection from the set if it existed
        const previousValue = this.dataset.previousValue;
        if (previousValue) {
            selectedUsers.delete(previousValue);
        }
        
        // Add new selection to the set
        if (this.value) {
            selectedUsers.add(this.value);
        }
        
        // Store current value for next change
        this.dataset.previousValue = this.value;
        
        // Update all other selects to reflect current selections
        updateUserSelects();
    });
    
    // Add to container
    container.appendChild(newRow);
}

function updateUserSelects() {
    const allUserSelects = document.querySelectorAll('.user-select');
    
    allUserSelects.forEach(select => {
        const currentValue = select.value;
        
        // Clear options except the first one
        while (select.options.length > 1) {
            select.remove(1);
        }
        
        // Add available users
        adUsers.forEach(user => {
            // Only add if not selected in another select or if it's the current selection of this select
            if (!selectedUsers.has(user.username) || user.username === currentValue) {
                const option = document.createElement('option');
                option.value = user.username;
                option.textContent = `${user.name} (${user.username})`;
                select.appendChild(option);
            }
        });
        
        // Restore current value if it exists
        if (currentValue) {
            select.value = currentValue;
        }
    });
}
</script>
</body>
</html>