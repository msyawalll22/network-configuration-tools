<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InterfacesVlan extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'interfaces_vlan';

    /**
     * The primary key for the model.
     *
     * @var array
     */
    protected $primaryKey = ['interface_id', 'vlan_id'];

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'interface_id',
        'vlan_id'
    ];

    /**
     * Get the interface associated with this VLAN assignment.
     */
    public function interface()
    {
        return $this->belongsTo(InterfaceModel::class, 'interface_id');
    }

    /**
     * Get the VLAN associated with this interface assignment.
     */
    public function vlan()
    {
        return $this->belongsTo(Vlan::class, 'vlan_id');
    }
}