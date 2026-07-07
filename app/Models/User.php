<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use LdapRecord\Laravel\Auth\AuthenticatesWithLdap;

class User extends Authenticatable
{
    use HasFactory, Notifiable, AuthenticatesWithLdap;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'password',
        'first_name',
        'last_name',
        'display_name',
        'job_title',
        'synced_from_ldap',
        'last_synced_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login' => 'datetime',
            'last_synced_at' => 'datetime',
            'permissions' => 'array',
            'activated' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /**
     * Override default login field to 'username'.
     */
    public function getAuthIdentifierName()
    {
        return 'username';
    }

    // Relationships

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function projectMemberships()
    {
        return $this->belongsToMany(Project::class, 'project_members')->withPivot('role')->withTimestamps();
    }

    public function ownedProjects()
    {
        return $this->hasMany(Project::class, 'user_id');
    }

    public function sharedProjects()
    {
        return $this->belongsToMany(Project::class, 'projects_members')->withPivot('role')->withTimestamps();
    }

}
