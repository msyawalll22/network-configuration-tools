<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterfaceModel extends Model
{
    protected $table = 'interfaces';

    protected $fillable = [
        'switch_id',
        'port_number',
        'port_name',
        'port_type',
        'speed',
        'description',
        'trunk_allowed_vlans',
        'is_shutdown',
    ];

    public function switch()
    {
        return $this->belongsTo(SwitchModel::class, 'switch_id');
    }

    public function vlans()
    {
        return $this->belongsToMany(Vlan::class, 'interface_vlan', 'interface_id', 'vlan_id');
    }

    public function lagInterface()
    {
        return $this->belongsTo(LinkAggregation::class, 'lag_id');
    }
}