<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Link Aggregations | InfraNet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/lag.css') }}" rel="stylesheet">
    <style>
        .assigned-highlight {
            background-color: rgba(25, 135, 84, 0.1);
            border-color: #198754 !important;
        }
        .in-use-highlight {
            background-color: rgba(220, 53, 69, 0.1);
            border-color: #dc3545 !important;
        }
        .interface-item {
            transition: all 0.2s ease;
        }
        .interface-item:hover {
            background-color: #f8f9fa;
        }
        .form-check-input:disabled ~ .interface-name {
            opacity: 0.6;
        }
    </style>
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
                    <a class="nav-link active" href="{{ url('link_aggregations') }}">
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
        <!-- Modern Header -->
        <div class="header">
            <div>
                <h1 class="page-title">
                    <i class="bi bi-link-45deg"></i> Link Aggregations
                </h1>
                <p class="text-muted mb-0">Manage your network link aggregations</p>
            </div>
            
            <!-- User Auth Section -->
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
                    <strong>Error!</strong>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="btn-close ms-auto" @click="show = false"></button>
            </div>
        </div>
        @endif
        
        <!-- Main Card with Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Link Aggregation Groups</h5>
                <div class="d-flex align-items-center">
                    <div class="input-group input-group-sm me-3" style="max-width: 200px;">
                        <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control form-control-sm" placeholder="Search...">
                    </div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#lagModal">
                        <i class="bi bi-plus-lg me-1"></i> Add LAG
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                @if($linkAggregations->count())
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Switch</th>
                                <th>Name</th>
                                <th>Type</th>
                                <th>Interfaces</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($linkAggregations as $link)
                            <tr>
                                <td>{{ $loop->iteration + ($linkAggregations->currentPage() - 1) * $linkAggregations->perPage() }}</td>
                                <td>{{ $link->switch->hostname ?? 'N/A' }}</td>
                                <td>{{ $link->name }}</td>
                                <td>
                                    <span class="badge bg-{{ $link->type === 'lacp' ? 'primary' : 'info' }}">
                                        {{ ucfirst($link->type) }}
                                    </span>
                                </td>
                                <td>
                                    @if($link->interfaces->count() > 0)
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach($link->interfaces->sortBy(function($interface) {
                                                // Natural sorting for interface names
                                                return preg_replace_callback('/(\d+)/', function($matches) {
                                                    return str_pad($matches[1], 10, '0', STR_PAD_LEFT);
                                                }, $interface->port_name);
                                            }) as $interface)
                                                <span class="badge bg-{{ in_array($interface->id, $allUsedInterfaces) ? 'danger' : 'secondary' }}">
                                                    {{ $interface->port_name }}
                                                    @if(in_array($interface->id, $allUsedInterfaces))
                                                        <i class="bi bi-exclamation-circle ms-1"></i>
                                                    @endif
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted">No interfaces</span>
                                    @endif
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
                                                    onclick="openManageInterfacesModal({{ $link->id }}, '{{ addslashes($link->name) }}')">
                                                    <i class="bi bi-plug"></i> Manage Interfaces
                                                </button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item" 
                                                    onclick="openEditModal({{ $link->id }}, '{{ $link->switch_id }}', '{{ addslashes($link->name) }}', '{{ $link->type }}')">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </button>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button class="dropdown-item text-danger" 
                                                    onclick="confirmDelete({{ $link->id }}, '{{ addslashes($link->name) }}')">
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
                
                <div class="p-3 border-top">
                    {{ $linkAggregations->links() }}
                </div>
                
                @else
                <div class="empty-state">
                    <i class="bi bi-link-45deg"></i>
                    <h5>No Link Aggregations found</h5>
                    <p class="text-muted">Get started by adding your first LAG</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add/Edit LAG Modal -->
<div class="modal fade" id="lagModal" tabindex="-1" aria-labelledby="lagModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form id="lagForm" method="POST" action="">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="lagModalLabel">Add New LAG</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="switch_id" class="form-label">Switch</label>
                            <select name="switch_id" id="switch_id" class="form-select" required>
                                <option value="">Select Switch</option>
                                @foreach($switches as $switch)
                                    <option value="{{ $switch->id }}">{{ $switch->hostname }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">LAG Name</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="e.g., Port-Channel1" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                            <select name="type" id="type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="lacp">LACP</option>
                                <option value="static">Static</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="modalSaveBtn">
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                    <span class="btn-text">Save LAG</span>
                </button>
            </div>
        </div>
    </form>
  </div>
</div>

<!-- Manage Interfaces Modal -->
<div class="modal fade" id="manageInterfacesModal" tabindex="-1" aria-labelledby="manageInterfacesModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <form id="manageInterfacesForm" method="POST" action="" class="w-100">
      @csrf
      @method('PUT')
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="manageInterfacesModalLabel">Manage LAG Interfaces</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <!-- Loading Spinner -->
          <div id="interfacesLoading" class="text-center py-5">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3 text-muted">Loading interfaces...</p>
          </div>

          <!-- Content loaded via AJAX -->
          <div id="interfacesContent" style="display: none;">
            @if ($errors->any())
              <div class="alert alert-danger mt-2">
                <ul class="mb-0">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <div class="mb-3">
              <label class="form-label">Select Interfaces</label>
              <div class="interface-list bg-white p-3 rounded border" id="interfaceList" style="max-height: 400px; overflow-y: auto;">
                <!-- Interface checkboxes will be injected here via JS -->
              </div>

              <input type="hidden" name="interface_ids" id="interfaceIds" value="">
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-lg me-1"></i> Cancel
          </button>
          <button type="submit" class="btn btn-success" id="saveInterfacesBtn">
            <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            <i class="bi bi-save me-1"></i>
            <span class="btn-text">Save Changes</span>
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
        <h5 class="modal-title">Delete LAG</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>Are you sure you want to delete LAG <strong id="deleteLagName"></strong>?</p>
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
  const baseUrl = "{{ url('link_aggregations') }}";
  const routes = {
    store: "{{ route('link_aggregations.store') }}",
    update: (id) => `${baseUrl}/${id}`,
    destroy: (id) => `${baseUrl}/${id}`,
    getInterfaces: (id) => `{{ url('laginterface') }}/${id}/edit`,
    manageInterfaces: (id) => `{{ url('laginterface') }}/${id}`
  };

  // Store modal instances
  let lagModalInstance = null;
  let manageInterfacesModalInstance = null;
  let deleteModalInstance = null;

  // Initialize modals when DOM is loaded
  document.addEventListener('DOMContentLoaded', function() {
    lagModalInstance = new bootstrap.Modal(document.getElementById('lagModal'));
    manageInterfacesModalInstance = new bootstrap.Modal(document.getElementById('manageInterfacesModal'));
    deleteModalInstance = new bootstrap.Modal(document.getElementById('deleteModal'));
  });

  // Natural sort comparison function
  function naturalCompare(a, b) {
    const ax = [], bx = [];
    
    a.replace(/(\d+)|(\D+)/g, function(_, $1, $2) { ax.push([$1 || Infinity, $2 || ""]) });
    b.replace(/(\d+)|(\D+)/g, function(_, $1, $2) { bx.push([$1 || Infinity, $2 || ""]) });
    
    while(ax.length && bx.length) {
      const an = ax.shift();
      const bn = bx.shift();
      const nn = (an[0] - bn[0]) || an[1].localeCompare(bn[1]);
      if(nn) return nn;
    }
    
    return ax.length - bx.length;
  }

  // Open edit modal - simplified version
  function openEditModal(id, switchId, name, type) {
    // Set form values
    document.getElementById('lagModalLabel').textContent = 'Edit LAG';
    document.getElementById('lagForm').action = routes.update(id);
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('switch_id').value = switchId;
    document.getElementById('name').value = name;
    document.getElementById('type').value = type;
    
    // Show the modal
    lagModalInstance.show();
  }

  // Delete confirmation and handling
  function confirmDelete(id, name) {
    document.getElementById('deleteLagName').textContent = name;
    document.getElementById('deleteForm').action = routes.destroy(id);
    deleteModalInstance.show();
  }

  document.getElementById('deleteForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const form = this;
    const submitBtn = form.querySelector('button[type="submit"]');
    const cancelBtn = form.querySelector('button[type="button"]');
    
    // UI feedback
    submitBtn.disabled = true;
    cancelBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Deleting...';
    
    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: new FormData(form)
      });

      const contentType = response.headers.get('content-type');
      let data;

      if (contentType?.includes('application/json')) {
        data = await response.json();
        if (!response.ok) throw new Error(data.message || 'Failed to delete');
      } else if (response.redirected) {
        window.location.href = response.url;
        return;
      } else {
        throw new Error(await response.text() || 'Unknown error occurred');
      }

      // Handle successful deletion
      if (data.redirect) {
        window.location.href = data.redirect;
      } else {
        window.location.reload();
      }
    } catch (error) {
      console.error('Delete error:', error);
      alert(error.message || 'An error occurred while deleting');
    } finally {
      // Reset UI
      submitBtn.disabled = false;
      cancelBtn.disabled = false;
      submitBtn.textContent = 'Delete';
      deleteModalInstance.hide();
    }
  });

  // Interface management with multiple selection support
  function openManageInterfacesModal(id, name) {
    const modalLabel = document.getElementById('manageInterfacesModalLabel');
    const modalForm = document.getElementById('manageInterfacesForm');
    const loadingElement = document.getElementById('interfacesLoading');
    const contentElement = document.getElementById('interfacesContent');
    const saveBtn = document.getElementById('saveInterfacesBtn');
    const interfaceList = document.getElementById('interfaceList');

    // Initialize modal
    modalLabel.textContent = `Manage Interfaces for ${name}`;
    modalForm.action = routes.manageInterfaces(id);
    loadingElement.style.display = 'block';
    contentElement.style.display = 'none';
    saveBtn.disabled = true;
    interfaceList.innerHTML = '';

    manageInterfacesModalInstance.show();

    // Load interfaces
    fetch(routes.getInterfaces(id), {
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      }
    })
    .then(response => {
      if (!response.ok) throw new Error('Failed to load interfaces');
      return response.json();
    })
    .then(data => {
      // Sort interfaces naturally by port name
      data.interfaces.sort((a, b) => naturalCompare(a.port_name, b.port_name));

      const selectedInterfaceIds = [];
      const hiddenInput = document.getElementById('interfaceIds');
      
      // Get all used interfaces from server-side (passed from controller)
      const allUsedInterfaces = @json($allUsedInterfaces);

      // Create interface items
      data.interfaces.forEach(intf => {
        const isAssigned = intf.status === 'assigned';
        const isInUse = allUsedInterfaces.includes(intf.id) && !isAssigned;
        
        if (isAssigned) selectedInterfaceIds.push(intf.id);

        const item = document.createElement('div');
        item.className = `interface-item d-flex align-items-center mb-2 p-2 border rounded ${isAssigned ? 'assigned-highlight' : ''} ${isInUse ? 'in-use-highlight' : ''}`;
        
        item.innerHTML = `
          <div class="form-check me-2">
            <input class="form-check-input interface-checkbox" type="checkbox" 
                   value="${intf.id}" 
                   id="interface-${intf.id}" 
                   ${isAssigned ? 'checked' : ''} 
                   ${isInUse ? 'disabled' : ''}>
          </div>
          <div class="interface-name flex-grow-1">${intf.port_name}</div>
          ${isAssigned ? '<span class="badge bg-success ms-2">Assigned</span>' : ''}
          ${isInUse ? '<span class="badge bg-danger ms-2">In Use</span>' : ''}
        `;

        interfaceList.appendChild(item);
      });

      hiddenInput.value = selectedInterfaceIds.join(',');

      // Handle checkbox changes for multiple selection
      interfaceList.addEventListener('change', (e) => {
        if (e.target.classList.contains('interface-checkbox')) {
          const checkboxes = interfaceList.querySelectorAll('.interface-checkbox:checked:not(:disabled)');
          const selectedIds = Array.from(checkboxes).map(cb => cb.value);
          
          hiddenInput.value = selectedIds.join(',');
          
          // Update UI highlights
          interfaceList.querySelectorAll('.interface-item').forEach(item => {
            const checkbox = item.querySelector('.interface-checkbox');
            if (checkbox.checked) {
              item.classList.add('assigned-highlight');
              if (!item.querySelector('.badge.bg-success')) {
                const badge = document.createElement('span');
                badge.className = 'badge bg-success ms-2';
                badge.innerText = 'Assigned';
                item.appendChild(badge);
              }
            } else {
              item.classList.remove('assigned-highlight');
              const badge = item.querySelector('.badge.bg-success');
              if (badge) badge.remove();
            }
          });
        }
      });

      // Show content
      loadingElement.style.display = 'none';
      contentElement.style.display = 'block';
      saveBtn.disabled = false;
    })
    .catch(error => {
      console.error('Interface load error:', error);
      loadingElement.innerHTML = `
        <div class="alert alert-danger">
          Failed to load interfaces. Please try again.
        </div>
        <button class="btn btn-primary mt-2" onclick="openManageInterfacesModal(${id}, '${name}')">
          <i class="bi bi-arrow-clockwise"></i> Retry
        </button>
      `;
    });
  }

  // Initialize dropdowns with boundary to viewport
  document.querySelectorAll('.dropdown-toggle').forEach(el => {
    new bootstrap.Dropdown(el, {
      boundary: 'viewport',
      popperConfig: {
        strategy: 'fixed'
      }
    });
  });

  // Reset form when add modal is shown via the "Add LAG" button
  document.getElementById('lagModal').addEventListener('show.bs.modal', function(e) {
    // Check if the trigger was the "Add LAG" button
    const addButton = document.querySelector('[data-bs-target="#lagModal"]');
    if (e.relatedTarget === addButton) {
      document.getElementById('lagModalLabel').textContent = 'Add New LAG';
      document.getElementById('lagForm').action = routes.store;
      document.getElementById('formMethod').value = 'POST';
      document.getElementById('switch_id').value = '';
      document.getElementById('name').value = '';
      document.getElementById('type').value = '';
    }
  });
</script>
</body>
</html>