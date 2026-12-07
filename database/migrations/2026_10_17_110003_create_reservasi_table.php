<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi')->unique();
            $table->foreignId('slot_parkir_id')->constrained('slot_parkir')->cascadeOnDelete();
            
            $table->unsignedBigInteger('user_id')->nullable();
            
            $table->string('nama_pemesan');
            $table->string('no_hp');
            $table->string('plat_nomor');
            $table->dateTime('waktu_masuk');
            $table->unsignedTinyInteger('durasi_jam');
            $table->unsignedInteger('biaya_reservasi');
            $table->string('status')->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};