<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slot_parkir', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blok_parkir_id')->constrained('blok_parkir')->cascadeOnDelete();
            $table->string('kode_slot')->unique();                    // contoh: A-01
            $table->string('status')->default('tersedia');            // tersedia | terisi | dipesan
            $table->unsignedSmallInteger('jarak_sensor_cm')->nullable(); // data sensor ultrasonik
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slot_parkir');
    }
};
