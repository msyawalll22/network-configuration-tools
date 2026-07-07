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
    Schema::create('interfaces', function (Blueprint $table) {
        $table->id();
        $table->foreignId('switch_id')->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->string('type');
        $table->unsignedBigInteger('lag_id')->nullable();

        // Foreign key to link_aggregations
        $table->foreign('lag_id')->references('id')->on('link_aggregations')->nullOnDelete();

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interfaces');
    }
};
