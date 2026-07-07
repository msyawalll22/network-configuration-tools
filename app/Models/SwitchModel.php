<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ModelPort;
use App\Models\SwitchInterface;
use App\Models\DevicePort;
use App\Models\Project;
use Illuminate\Support\Str;

class SwitchModel extends Model
{
    use HasFactory;

    protected $table = 'models';

    protected $fillable = [
        'vendor',
        'model_name',
        'port_count',
        'notes',
    ];

    public function modelPorts()
    {
        return $this->hasMany(ModelPort::class, 'model_id');
    }

    public function ports()
    {
        return $this->hasMany(ModelPort::class, 'model_id');
    }

    public function switches()
    {
        return $this->hasMany(SwitchInterface::class, 'model_id');
    }

    public function devicePorts()
    {
        return $this->hasMany(DevicePort::class, 'model_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function switch()
    {
        return $this->belongsTo(SwitchInterface::class, 'switch_id');
    }

    protected static function booted()
    {
        static::created(function ($model) {
            $portCount = (int) $model->port_count;
            $vendor = strtolower($model->vendor);

            for ($i = 1; $i <= $portCount; $i++) {
                $portName = self::generatePortName($vendor, $i);

                $model->modelPorts()->create([
                    'port_number' => $i,
                    'port_name'   => $portName,
                    'port_type'   => 'access',
                    'description' => null,
                    'medium'      => 'copper',
                ]);
            }
        });
    }

    /**
     * Generate port name based on vendor.
     */
    protected static function generatePortName(string $vendor, int $i): string
    {
        return match (true) {
            Str::contains($vendor, 'cisco')    => "GigabitEthernet0/$i",
            Str::contains($vendor, 'huawei')   => "GigabitEthernet0/0/$i",
            Str::contains($vendor, 'h3c')      => "GE1/0/$i",
            Str::contains($vendor, 'juniper')  => "ge-0/0/$i",
            Str::contains($vendor, 'mikrotik') => "ether$i",
            Str::contains($vendor, 'arista')   => "Ethernet$i",
            Str::contains($vendor, 'tp-link')  => "port$i",
            Str::contains($vendor, 'netgear')  => "port$i",
            Str::contains($vendor, 'd-link')   => "port$i",
            default                            => "port$i",
        };
    }
}
