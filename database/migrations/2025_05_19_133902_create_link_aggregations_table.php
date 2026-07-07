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
    Schema::create('link_aggregations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('switch_id')->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->enum('type', ['lacp', 'static']);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('link_aggregations');
    }
};
