<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vlan extends Model
{
    protected $table = 'vlans';

    protected $fillable = [
        'vlan_id',
        'name',
        'notes',
        'membership',
    ];

   

    // Each VLAN is connected to many interfaces
    public function interfaces()
    {
        return $this->belongsToMany(SwitchInterface::class, 'interface_vlan', 'vlan_id', 'interface_id');
    }

    public function switches()
{
    return $this->belongsToMany(NetworkSwitch::class, 'switch_vlan')
                ->withPivot('primary_ip')
                ->withTimestamps();
}

}
