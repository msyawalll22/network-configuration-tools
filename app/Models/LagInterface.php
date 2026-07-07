<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class LagInterface extends Pivot
{
    protected $table = 'lag_interfaces';

    protected $fillable = ['lag_id', 'interface_id'];

    public $timestamps = true;

    public function interface()
{
    return $this->belongsTo(\App\Models\SwitchInterface::class, 'interface_id');
}


public function lag()
{
    return $this->belongsTo(\App\Models\LinkAggregation::class, 'lag_id');
}



}

