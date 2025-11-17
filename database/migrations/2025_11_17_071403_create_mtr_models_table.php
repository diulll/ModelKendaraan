<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
 
    public function up(): void
    {
        Schema::create('mtr_models', function (Blueprint $table) {
            $table->id();
            $table->string('model');
            $table->bigInteger('harga');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('mtr_models');
    }
};
