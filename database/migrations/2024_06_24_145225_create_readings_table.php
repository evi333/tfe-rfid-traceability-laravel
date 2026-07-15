<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('readings', function (Blueprint $table) {
            $table->id();
            $table->string('tag');
            $table->timestamps();
            $table->string('status')->nullable();
            $table->string('painted_number')->nullable();
            $table->string('material_number')->nullable();
            $table->string('geometry')->nullable();
            $table->string('color')->nullable();
            $table->string('booked')->nullable();
            $table->string('control')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('readings');
    }
};
