<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | InfraNet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/profile.css') }}" rel="stylesheet">
</head>
<body>
<div class="app-container">
    <!-- Modern Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h4 class="mb-0">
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
                    <a class="nav-link active" href="{{ url('my-profile') }}">
                        <i class="bi bi-person-circle"></i>
                        <span>My Profile</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <div>
                <h1 class="page-title">
                    <i class="bi bi-person-circle"></i> My Profile
                </h1>
                <p class="text-muted mb-0">Manage your account information</p>
            </div>
            
            <div class="d-flex align-items-center">
                @auth
                @php $user = auth()->user(); @endphp
                <div class="d-flex align-items-center me-4">
                    <div class="avatar me-2">
                        {{ strtoupper(substr($user->username, 0, 3)) }}
                    </div>
                    <div>
                        <div class="fw-medium">{{ $user->username }}</div>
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
        
        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-header d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1 text-white"><i class="fas fa-user-circle me-2"></i>Profile Information</h2>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="profile-detail row align-items-center">
                    <div class="col-md-3 detail-label">
                        <i class="fas fa-user"></i>Username
                    </div>
                    <div class="col-md-9 detail-value">{{ $user->username }}</div>
                </div>

                <div class="profile-detail row align-items-center">
                    <div class="col-md-3 detail-label">
                        <i class="fas fa-user"></i>First Name
                    </div>
                    <div class="col-md-9 detail-value">{{ $user->first_name }}</div>
                </div>

                <div class="profile-detail row align-items-center">
                    <div class="col-md-3 detail-label">
                        <i class="fas fa-user"></i>Last Name
                    </div>
                    <div class="col-md-9 detail-value">{{ $user->last_name }}</div>
                </div>

                <div class="profile-detail row align-items-center">
                    <div class="col-md-3 detail-label">
                        <i class="fas fa-signature"></i>Display Name
                    </div>
                    <div class="col-md-9 detail-value">{{ $user->display_name ?: 'Not set' }}</div>
                </div>

                <div class="profile-detail row align-items-center">
                    <div class="col-md-3 detail-label">
                        <i class="fas fa-envelope"></i>Email
                    </div>
                    <div class="col-md-9 detail-value">{{ $user->email }}</div>
                </div>

                <div class="profile-detail row align-items-center">
                    <div class="col-md-3 detail-label">
                        <i class="fas fa-briefcase"></i>Job Title
                    </div>
                    <div class="col-md-9 detail-value">{{ $user->job_title ?: 'Not specified' }}</div>
                </div>

                <!-- LDAP Sync Information -->
                <div class="profile-detail row align-items-center">
                    <div class="col-md-3 detail-label">
                        <i class="fas fa-sync-alt"></i>LDAP Sync
                    </div>
                    <div class="col-md-9 detail-value">
                        @if($user->synced_from_ldap)
                            <span class="badge bg-success">Synced</span>
                            <small class="text-muted ms-2">
                                @if($user->last_synced_at)
                                    Last synced: {{ $user->last_synced_at->format('M j, Y H:i') }}
                                @else
                                    Never synced
                                @endif
                            </small>
                        @else
                            <span class="badge bg-secondary">Disabled</span>
                            <small class="text-muted ms-2">Local account</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>