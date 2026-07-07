<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    // View: anyone with any role (owner/editor/viewer)
    public function view(User $user, Project $project)
    {
        return $project->user_id === $user->id || $project->members->contains($user->id);
    }

    // Update: owner or editor only
    public function update(User $user, Project $project)
    {
        if ($project->user_id === $user->id) {
            return true; // owner can update
        }

        $member = $project->members()->where('user_id', $user->id)->first();
        return $member && $member->pivot->role === 'editor';
    }

    // Delete: owner only
    public function delete(User $user, Project $project)
    {
        return $project->user_id === $user->id;
    }
}
