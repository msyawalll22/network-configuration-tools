<?php
namespace App\Models;
use App\Models\NetworkSwitch;
use Illuminate\Database\Eloquent\Model;

class LinkAggregation extends Model
{


    protected $table = 'lag';  // Tell Laravel to use 'lag' table
    protected $fillable = [
        'switch_id',
        'name',
        'type', // lacp or static
    ];

  public function switch()
{
    return $this->belongsTo(NetworkSwitch::class, 'switch_id');
}


   public function interfaces()
{
    return $this->belongsToMany(SwitchInterface::class, 'lag_interfaces', 'lag_id', 'interface_id')
                ->using(LagInterface::class);
}

}
