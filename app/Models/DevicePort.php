<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DevicePort extends Model
{
    protected $table = 'device_ports';

    protected $fillable = [
        'switch_id',
        'model_id',    // Correct column name
        'port_number',
        'port_type',
        'port_name',
        'speed',
        'medium',
        'description',
    ];

    public function switchModel()
    {
        return $this->belongsTo(SwitchModel::class, 'model_id');  // Correct foreign key
    }

    public function switch()
    {
        return $this->belongsTo(NetworkSwitch::class, 'switch_id');
    }

    
}

