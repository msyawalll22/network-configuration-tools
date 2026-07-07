<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutingEntry extends Model
{
    protected $fillable = [
        'switch_id',
        'destination',
        'next_hop',
    ];

    public function networkSwitch()
    {
        return $this->belongsTo(NetworkSwitch::class, 'switch_id');
    }
}
