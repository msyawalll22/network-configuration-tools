<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SwitchModel;
use App\Models\Project;
use App\Models\Location;
use App\Models\SwitchInterface;
use App\Models\Vlan;
use App\Models\LinkAggregation;
use App\Models\RoutingEntry;
use App\Models\DevicePort;
use App\Models\LagInterface;

class NetworkSwitch extends Model
{
    protected $table = 'switches';

    protected $fillable = [
        'project_id',
        'model_id',
        'location_id',
        'hostname',       // Renamed from 'name'
        'ip_address',
        'management_vlan',
        'vendor',
        'model_name',
        'description',    // Newly added
        'ports',          // Newly added
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function model()
    {
        return $this->belongsTo(SwitchModel::class, 'model_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function interfaces()
    {
        return $this->hasMany(SwitchInterface::class, 'switch_id');
    }

    public function vlans()
    {
        return $this->belongsToMany(Vlan::class, 'switch_vlan', 'switch_id', 'vlan_id')
                    ->withPivot('primary_ip')
                    ->withTimestamps();
    }

    public function linkAggregations()
    {
        return $this->hasMany(LinkAggregation::class, 'switch_id');
    }

    public function routingEntries()
    {
        return $this->hasMany(RoutingEntry::class, 'switch_id');
    }

    public function devicePorts()
    {
        return $this->hasMany(DevicePort::class, 'switch_id');
    }

    public function lags()
    {
        return $this->hasMany(LinkAggregation::class, 'switch_id');
    }

    public function lagInterfaces()
    {
        return $this->hasManyThrough(
            LagInterface::class,
            LinkAggregation::class,
            'switch_id',   // Foreign key on LinkAggregation
            'lag_id',      // Foreign key on LagInterface
            'id',          // Local key on NetworkSwitch
            'id'           // Local key on LinkAggregation
        );
    }

    
}
