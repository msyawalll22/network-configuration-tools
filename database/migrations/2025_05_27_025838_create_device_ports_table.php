<?php

// database/migrations/xxxx_xx_xx_create_device_ports_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDevicePortsTable extends Migration
{
    public function up()
    {
        Schema::create('device_ports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('models_id')->constrained('models')->onDelete('cascade'); 
            // change 'devices' to your actual devices table if different
            $table->integer('port_number');
            $table->string('port_type');
            $table->string('port_name');
            $table->string('speed');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('device_ports');
    }
}
