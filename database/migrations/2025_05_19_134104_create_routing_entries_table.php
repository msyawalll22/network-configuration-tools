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
    Schema::create('routing_entries', function (Blueprint $table) {
        $table->id();
        $table->foreignId('switch_id')->constrained()->cascadeOnDelete();
        $table->string('destination'); // CIDR format e.g. 192.168.1.0/24
        $table->string('next_hop');    // IP address of next hop
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routing_entries');
    }
};
