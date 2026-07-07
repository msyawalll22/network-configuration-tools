<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;  // <-- add this

class Project extends Model
{
    protected $fillable = [
        'name',
        'description',
        'user_id',
    ];

    public function owner()
{
    return $this->belongsTo(User::class, 'user_id');
}


    public function members()
    {
        return $this->belongsToMany(User::class, 'project_members')->withPivot('role')->withTimestamps();
    }

    public function networkSwitches()
    {
        return $this->hasMany(NetworkSwitch::class);
    }

    public function userRole()
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        if ($this->user_id === $user->id) {
            return 'owner';
        }

        $member = $this->members()->where('user_id', $user->id)->first();
        return $member?->pivot->role ?? null;
    }

    public function switches()
    {
        return $this->hasMany(NetworkSwitch::class, 'project_id');
    }
}
