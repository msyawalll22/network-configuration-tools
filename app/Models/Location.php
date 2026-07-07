<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'site_name',
        'building_name',
        'floor',
        'room',
        'address',
    ];

    /**
     * A location can have many switches (assuming you have a Switch model).
     */
    public function switches(): HasMany
    {
        return $this->hasMany(SwitchInterface::class); // Update with your actual Switch model class
    }
}
