<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Routing Entries | InfraNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('css/routing.css') }}" rel="stylesheet">
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                    <a class="nav-link active" href="{{ route('routing-entries.index') }}">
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
        <!-- Modern Header -->
        <div class="header">
            <div>
                <h1 class="page-title">
                    <i class="bi bi-signpost"></i> Routing Entries
                </h1>
                <p class="text-muted mb-0">Manage your network routing entries</p>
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
        
        <!-- Modern Alerts -->
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" class="alert alert-success alert-floating" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div>
                    <strong>Success!</strong> {{ session('success') }}
                </div>
                <button type="button" class="btn-close ms-auto" @click="show = false"></button>
            </div>
        </div>
        @endif

        @if ($errors->any())
        <div x-data="{ show: true }" x-show="show" class="alert alert-danger alert-floating" role="alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>
                    <strong>Error!</strong> Please check the form for errors.
                </div>
                <button type="button" class="btn-close ms-auto" @click="show = false"></button>
            </div>
        </div>
        @endif
        
       <!-- Routing Entries Table Section -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Routing Entries</h5>
        <div class="d-flex align-items-center">
            <div class="input-group input-group-sm me-3" style="max-width: 200px;">
                <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control form-control-sm" placeholder="Search...">
            </div>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-lg me-1"></i> Add Entry
            </button>
        </div>
    </div>
</div>
      <div class="card">
    <div class="card-body p-0">
        @if($entries->count())
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-top-0">Switch</th>
                        <th class="border-top-0">Destination</th>
                        <th class="border-top-0">Next Hop</th>
                        <th class="border-top-0 text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entries as $entry)
                    <tr>
                        <td>
                            @if($entry->networkSwitch)
                                {{ $entry->networkSwitch->hostname }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                        <td>{{ $entry->destination }}</td>
                        <td>{{ $entry->next_hop }}</td>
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
                                            data-bs-target="#editModal"
                                            data-id="{{ $entry->id }}"
                                            data-switch_id="{{ $entry->switch_id }}"
                                            data-destination="{{ $entry->destination }}"
                                            data-next_hop="{{ $entry->next_hop }}">
                                            <i class="bi bi-pencil me-2"></i> Edit
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item text-danger" 
                                                data-bs-toggle="modal"
                                                data-bs-target="#deleteModal"
                                                data-id="{{ $entry->id }}"
                                                data-destination="{{ $entry->destination }}">
                                            <i class="bi bi-trash me-2"></i> Delete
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
        
        @if($entries->hasPages())
        <div class="p-3 border-top">
            {{ $entries->links() }}
        </div>
        @endif
        
        @else
        <div class="empty-state p-5 text-center">
            <i class="bi bi-signpost text-muted" style="font-size: 3rem;"></i>
            <h5 class="mt-3">No routing entries found</h5>
            <p class="text-muted">Get started by adding your first routing entry</p>
        </div>
        @endif
    </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" action="{{ route('routing-entries.store') }}">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="createModalLabel">Add Routing Entry</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <div class="mb-3">
                <label for="switch_id" class="form-label">Switch</label>
                <select name="switch_id" class="form-select" required>
                  <option value="" selected disabled>Select a switch</option>
                  @foreach($switches as $switch)
                    <option value="{{ $switch->id }}">{{ $switch->hostname }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="mb-3">
                <label for="destination" class="form-label">Destination</label>
                <input type="text" name="destination" class="form-control" placeholder="e.g. 192.168.1.0/24" required>
              </div>
            </div>
            <div class="col-md-12">
              <div class="mb-3">
                <label for="next_hop" class="form-label">Next Hop</label>
                <input type="text" name="next_hop" class="form-control" placeholder="e.g. 192.168.1.1" required>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            <span class="btn-text">Add Entry</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" id="editForm">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Routing Entry</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
              <div class="mb-3">
                <label for="edit_switch_id" class="form-label">Switch</label>
                <select name="switch_id" id="edit_switch_id" class="form-select" required>
                  @foreach($switches as $switch)
                    <option value="{{ $switch->id }}">{{ $switch->hostname }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-12">
              <div class="mb-3">
                <label for="edit_destination" class="form-label">Destination</label>
                <input type="text" name="destination" id="edit_destination" class="form-control" required>
              </div>
            </div>
            <div class="col-md-12">
              <div class="mb-3">
                <label for="edit_next_hop" class="form-label">Next Hop</label>
                <input type="text" name="next_hop" id="edit_next_hop" class="form-control" required>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">
            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            <span class="btn-text">Update Entry</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" id="deleteForm">
        @csrf
        @method('DELETE')
        <div class="modal-header">
          <h5 class="modal-title">Delete Routing Entry</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to delete routing entry <strong id="deleteEntryName"></strong>?</p>
          <p class="text-danger">This action cannot be undone.</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger">Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Handle edit modal population
  const editModal = document.getElementById('editModal');
  if (editModal) {
    editModal.addEventListener('show.bs.modal', function(event) {
      const button = event.relatedTarget;
      const id = button.getAttribute('data-id');
      const switchId = button.getAttribute('data-switch_id');
      const destination = button.getAttribute('data-destination');
      const nextHop = button.getAttribute('data-next_hop');
      
      const form = editModal.querySelector('#editForm');
      form.action = `/routing-entries/${id}`;
      
      document.getElementById('edit_switch_id').value = switchId;
      document.getElementById('edit_destination').value = destination;
      document.getElementById('edit_next_hop').value = nextHop;
    });
  }

  // Handle delete modal
  const deleteModal = document.getElementById('deleteModal');
  if (deleteModal) {
    deleteModal.addEventListener('show.bs.modal', function(event) {
      const button = event.relatedTarget;
      const id = button.getAttribute('data-id');
      const destination = button.getAttribute('data-destination');
      
      const form = deleteModal.querySelector('#deleteForm');
      form.action = `/routing-entries/${id}`;
      
      document.getElementById('deleteEntryName').textContent = destination;
    });
  }

  // Add loading state to form submissions
  document.getElementById('createModal')?.querySelector('form')?.addEventListener('submit', function() {
    const btn = this.querySelector('.btn-primary');
    btn.querySelector('.btn-text').textContent = 'Saving...';
    btn.querySelector('.spinner-border').classList.remove('d-none');
    btn.disabled = true;
  });

  document.getElementById('deleteForm')?.addEventListener('submit', function() {
    const btn = this.querySelector('.btn-danger');
    btn.querySelector('.btn-text').textContent = 'Deleting...';
    btn.querySelector('.spinner-border').classList.remove('d-none');
    btn.disabled = true;
  });

  // Initialize dropdowns with boundary to viewport
  document.querySelectorAll('.dropdown-toggle').forEach(el => {
    new bootstrap.Dropdown(el, {
      boundary: 'viewport',
      popperConfig: {
        strategy: 'fixed'
      }
    });
  });

  // Define routes for consistency
  const baseUrl = "{{ url('routing-entries') }}";
  const routes = {
    store: "{{ route('routing-entries.store') }}",
    update: (id) => `${baseUrl}/${id}`
  };
</script>
</body>
</html>