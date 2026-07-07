<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('model_ports', function (Blueprint $table) {
            $table->id(); // BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY
            $table->foreignId('model_id')
                  ->constrained('models')
                  ->onDelete('cascade');
            $table->string('port_number', 5);
            $table->string('port_name', 50)->nullable();
            $table->enum('port_type', ['access', 'trunk', 'uplink', 'hybrid'])->default('access');
            $table->enum('speed', ['10Mbps', '100Mbps', '1Gbps', '10Gbps', '40Gbps', '100Gbps', 'other'])->default('1Gbps');
            $table->enum('medium', ['copper', 'fiber', 'other'])->default('copper');
            $table->string('description', 255)->nullable();
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('model_ports');
    }
};

