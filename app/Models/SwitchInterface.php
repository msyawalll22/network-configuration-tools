<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\NetworkSwitch;
use App\Models\Vlan;
use App\Models\LagInterface;
use App\Models\LinkAggregation;
use App\Models\DevicePort;

class SwitchInterface extends Model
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


    public function networkSwitch()
    {
        return $this->belongsTo(NetworkSwitch::class, 'switch_id');
    }

    public function vlans()
    {
        return $this->belongsToMany(Vlan::class, 'interface_vlan', 'interface_id', 'vlan_id');
    }

    public function lagInterfaces()
    {
        return $this->hasMany(LagInterface::class, 'interface_id');
    }

    public function linkAggregations()
    {
        return $this->belongsToMany(LinkAggregation::class, 'lag_interfaces', 'interface_id', 'lag_id');
    }

    public function devicePort()
{
    return $this->belongsTo(DevicePort::class, 'device_port_id');
}


}
