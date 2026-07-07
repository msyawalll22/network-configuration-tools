<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('lag_interfaces', function (Blueprint $table) {
        $table->id();
        $table->foreignId('lag_id')->constrained('link_aggregations')->cascadeOnDelete();
        $table->foreignId('interface_id')->constrained('interfaces')->cascadeOnDelete();
        $table->timestamps();

        $table->unique(['lag_id', 'interface_id']);
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lag_interfaces');
    }
};
