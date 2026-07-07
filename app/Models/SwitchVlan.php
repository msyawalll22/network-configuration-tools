<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SwitchVlan extends Model
{
    protected $table = 'switch_vlan';

    protected $fillable = [
        'switch_id',
        'vlan_id',
        'primary_ip'
    ];

    public $timestamps = true;

    // In App\Models\SwitchVlan
public function vlan()
{
    return $this->belongsTo(Vlan::class, 'vlan_id');
}

}

