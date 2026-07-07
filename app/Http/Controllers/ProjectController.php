<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use LdapRecord\Models\ActiveDirectory\Group;
use LdapRecord\Models\ActiveDirectory\User as LdapUser;

class ProjectController extends Controller
{
    const LDAP_TIMEOUT = 5;
    const LDAP_CACHE_DURATION = 3600; // 1 hour

    public function index()
    {
        $user = Auth::user();

        $projects = Project::with(['owner', 'members'])
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhereHas('members', fn($q) => $q->where('user_id', $user->id));
            })
            ->get()
            ->each(function ($project) use ($user) {
                $project->userRole = $this->getUserRole($project, $user);
                $project->shared_users_json = $this->getSharedUsersJson($project);
            });

        return view('project', [
            'projects' => $projects,
            'ldapUsers' => $this->getCachedLdapUsers()
        ]);
    }

    public function show(Project $project)
    {
        $user = Auth::user();

        if ($project->user_id !== $user->id && !$project->members->contains($user)) {
            abort(403, 'Unauthorized');
        }

        $project->load(['members', 'owner']);
        $userRole = $this->getUserRole($project, $user);

        return view('project', [
            'projects' => collect([$project]),
            'project' => $project,
            'userRole' => $userRole,
            'ldapUsers' => $this->getCachedLdapUsers()
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProjectRequest($request);
        
        try {
            $user = Auth::user();
            
            if (!$user) {
                Log::error('Project creation attempt without authenticated user');
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $project = Project::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'user_id' => $user->id
            ]);

            // Add creator as owner
            $project->members()->attach($user->id, ['role' => 'owner']);
            
            // Handle shared users if provided
            if (!empty($validated['shared_users'])) {
                $this->handleProjectMembers($project, $validated['shared_users']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Project created successfully',
                'project' => $project->load(['owner', 'members'])
            ], 201);

        } catch (\Exception $e) {
            Log::error("Project creation failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create project',
                'error' => $e->getMessage()
            ], 500);
        }
    }

  public function assignUser(Request $request, Project $project)
{
    $currentUser = Auth::user();

    // Check authorization
    if (!$this->canEditProject($project, $currentUser)) {
        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to add members to this project',
        ], 403);
    }

    // Validate input
    $validated = $request->validate([
        'username' => 'required|string',
        'role' => 'required|in:viewer,editor',
    ]);

    try {
        // Get or create the target user
        $targetUser = $this->findOrCreateUser($validated['username']);

        if (!$targetUser) {
            return response()->json([
                'success' => false,
                'message' => 'User not found in LDAP or system',
            ], 404);
        }

        // Check if user is already a member
        $existingMember = $project->members()
            ->where('user_id', $targetUser->id)
            ->first();

        if ($existingMember) {
            // Check if role is different
            if ($existingMember->pivot->role !== $validated['role']) {
                $project->members()->updateExistingPivot($targetUser->id, ['role' => $validated['role']]);
                return response()->json([
                    'success' => true,
                    'message' => 'User role updated successfully',
                    'user' => [
                        'id' => $targetUser->id,
                        'username' => $targetUser->username,
                        'name' => $targetUser->name,
                        'role' => $validated['role'],
                        'canRemove' => true // Add flag for removal capability
                    ],
                ]);
            }
            return response()->json([
                'success' => false,
                'message' => 'User is already a member with the same role',
            ], 400);
        }

        // Attach the new member
        $project->members()->attach($targetUser->id, ['role' => $validated['role']]);

        return response()->json([
            'success' => true,
            'message' => 'Team member added successfully',
            'notification' => 'Team member added successfully', // Added notification message
            'user' => [
                'id' => $targetUser->id,
                'username' => $targetUser->username,
                'name' => $targetUser->name,
                'role' => $validated['role'],
                'canRemove' => true // Add flag for removal capability
            ],
        ]);

    } catch (\Exception $e) {
        Log::error('Failed to add team member: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to add team member: ' . $e->getMessage(),
        ], 500);
    }
}

public function removeUser(Request $request, Project $project)
{
    $currentUser = Auth::user();

    // Check authorization
    if (!$this->canEditProject($project, $currentUser)) {
        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to remove members from this project',
        ], 403);
    }

    // Validate input
    $validated = $request->validate([
        'user_id' => 'required|integer|exists:users,id',
    ]);

    $targetUserId = $validated['user_id'];

    // Prevent removing the owner
    if ($project->user_id === $targetUserId) {
        return response()->json([
            'success' => false,
            'message' => 'Cannot remove project owner',
        ], 403);
    }

    try {
        $project->members()->detach($targetUserId);
        
        return response()->json([
            'success' => true,
            'message' => 'Team member removed successfully',
            'notification' => 'Team member removed successfully', // Added notification message
            'user_id' => $targetUserId
        ]);
        
    } catch (\Exception $e) {
        Log::error("User removal failed: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to remove user',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function fetchADUsers(Request $request)
    {
        try {
            $groupDn = env('LDAP_GROUP_DN');
            if (!$groupDn) {
                throw new \Exception('LDAP_GROUP_DN is not set in .env');
            }

            $group = Group::find($groupDn);
            if (!$group) {
                throw new \Exception("Group not found at DN: $groupDn");
            }

            $results = $group->members()->get()->map(function ($user) {
                return [
                    'id' => $user->getConvertedGuid(),
                    'name' => $user->getFirstAttribute('cn'),
                    'username' => $user->getFirstAttribute('samaccountname'),
                    'email' => $user->getFirstAttribute('mail'),
                    'dn' => $user->getDn(),
                ];
            });

            return response()->json($results);
        } catch (\Exception $e) {
            Log::error("LDAP Fetch Failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    protected function getCachedLdapUsers()
    {
        return Cache::remember('ldap_users', self::LDAP_CACHE_DURATION, function () {
            try {
                $group = Group::find(env('LDAP_GROUP_DN'));
                if (!$group) {
                    throw new \Exception("LDAP group not found");
                }

                return $group->members()
                    ->select(['cn', 'mail', 'samaccountname', 'objectguid'])
                    ->get()
                    ->map(fn($user) => [
                        'id' => $user->getConvertedGuid(),
                        'name' => $user->getFirstAttribute('cn') ?? 'Unknown',
                        'email' => $user->getFirstAttribute('mail') ?? null,
                        'username' => $user->getFirstAttribute('samaccountname') ?? null,
                        'dn' => $user->getDn()
                    ]);
            } catch (\Exception $e) {
                Log::error("LDAP Connection Failed: " . $e->getMessage());
                return collect();
            }
        });
    }

    protected function handleProjectMembers(Project $project, array $sharedUsers)
    {
        $membersToAdd = [];
        $currentMembers = $project->members()->where('user_id', '!=', $project->user_id)
            ->pluck('user_id')->toArray();

        foreach ($sharedUsers as $shared) {
            if (empty($shared['username'])) {
                continue;
            }

            $user = $this->findOrCreateUser($shared['username']);
            if ($user && $user->id != $project->user_id) {
                $membersToAdd[$user->id] = ['role' => $shared['role'] ?? 'viewer'];
            }
        }

        // First, remove members not in the new list (except owner)
        $project->members()
            ->where('user_id', '!=', $project->user_id)
            ->whereNotIn('user_id', array_keys($membersToAdd))
            ->detach();

        // Then sync the new members
        foreach ($membersToAdd as $userId => $roleData) {
            if ($project->members()->where('user_id', $userId)->exists()) {
                // Update existing member's role
                $project->members()->updateExistingPivot($userId, $roleData);
            } else {
                // Add new member
                $project->members()->attach($userId, $roleData);
            }
        }
    }

    protected function findOrCreateUser(string $username)
    {
        $user = User::where('username', $username)->first();
        if ($user) {
            return $user;
        }

        $ldapUser = $this->findLdapUser($username);
        if (!$ldapUser) {
            return null;
        }

        return User::create([
            'name' => $ldapUser['name'] ?? 'AD User',
            'username' => $username,
            'email' => $ldapUser['email'] ?? $username . '@ev-dynamic.com',
            'password' => bcrypt(Str::random(24))
        ]);
    }

    protected function findLdapUser(string $username)
    {
        $ldapUsers = $this->getCachedLdapUsers();
        return $ldapUsers->firstWhere('username', $username);
    }

    protected function getUserRole(Project $project, User $user)
    {
        if ($project->user_id === $user->id) {
            return 'owner';
        }
        return $project->members()->where('user_id', $user->id)->first()?->pivot->role;
    }

    protected function getSharedUsersJson(Project $project)
    {
        return $project->members->map(fn($m) => [
            'id' => $m->id,
            'username' => $m->username,
            'name' => $m->name,
            'role' => $m->pivot->role
        ])->toJson();
    }

    protected function validateProjectRequest(Request $request)
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'shared_users' => 'nullable|array',
            'shared_users.*.username' => 'required_with:shared_users|string',
            'shared_users.*.role' => 'required_with:shared_users|in:viewer,editor'
        ]);
    }

    protected function authorizeProjectAccess(Project $project)
    {
        $userRole = $this->getUserRole($project, Auth::user());
        if (!in_array($userRole, ['owner', 'editor'])) {
            abort(403, 'Unauthorized');
        }
    }

    public function destroy(Project $project)
{
    $user = Auth::user();
    if (!$user || $project->user_id != $user->id) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized',
            'notification' => 'Unauthorized to delete project'
        ], 403);
    }

    try {
        $project->delete();
        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully',
            'notification' => 'Project deleted successfully'
        ]);
    } catch (\Exception $e) {
        Log::error("Project deletion failed: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete project',
            'notification' => 'Failed to delete project',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function update(Request $request, Project $project)
    {
        $user = Auth::user();
        if (!$this->canEditProject($project, $user)) {
            return back()->with('error', 'Unauthorized');
        }

        try {
            $validated = $this->validateProjectRequest($request);
            $project->update([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null
            ]);

            if (isset($validated['shared_users'])) {
                $this->handleProjectMembers($project, $validated['shared_users']);
            }

            return back()->with('success', 'Project updated');

        } catch (\Exception $e) {
            Log::error("Project update failed: " . $e->getMessage());
            return back()->with('error', 'Failed to update');
        }
    }

    protected function canEditProject(Project $project, ?User $user)
    {
        if (!$user) return false;
        $role = $this->getUserRole($project, $user);
        return in_array($role, ['owner', 'editor']);
    }
}