<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up()
{
    Schema::create('interface_vlan', function (Blueprint $table) {
        $table->unsignedBigInteger('interface_id');
        $table->unsignedBigInteger('vlan_id');

        $table->foreign('interface_id')->references('id')->on('interfaces')->onDelete('cascade');
        $table->foreign('vlan_id')->references('id')->on('vlans')->onDelete('cascade');

        $table->primary(['interface_id', 'vlan_id']);
    });
}

public function down()
{
    Schema::dropIfExists('interface_vlan');
}

};
