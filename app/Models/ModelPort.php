<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\SwitchModel;

class ModelPort extends Model
{
    protected $table = 'model_ports';

    protected $fillable = [
        'model_id',
        'port_number',
        'port_name',
        'port_type',
        'speed',
        'medium',
        'description',
    ];

    public function model(): BelongsTo
    {
        return $this->belongsTo(SwitchModel::class, 'model_id');
    }
}
