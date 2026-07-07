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
    Schema::create('vlans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('switch_id')->constrained()->cascadeOnDelete();
        $table->unsignedSmallInteger('vlan_id'); // VLAN ID is a small number
        $table->string('name');
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vlans');
    }
};
