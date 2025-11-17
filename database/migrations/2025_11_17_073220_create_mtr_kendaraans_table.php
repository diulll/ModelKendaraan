<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('mtr_kendaraans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('model_id');
            $table->unsignedBigInteger('warna_id');
            $table->integer('cc');
            $table->string('no_mesin');
            $table->string('no_rangka');
            $table->foreign('model_id')->references('id')->on('mtr_models');
            $table->foreign('warna_id')->references('id')->on('mtr_warnas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mtr_kendaraans');
    }
};
