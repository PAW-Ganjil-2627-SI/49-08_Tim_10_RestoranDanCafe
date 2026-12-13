<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('area')) {
            Schema::create('area', function (Blueprint $table) {
                $table->integer('id_area', true);
                $table->string('nama_area', 100);
            });
        }

        if (!Schema::hasTable('meja')) {
            Schema::create('meja', function (Blueprint $table) {
                $table->integer('id_meja', true);
                $table->integer('nomor_meja')->unique();
                $table->integer('id_area');
                $table->integer('kapasitas');
                $table->foreign('id_area')->references('id_area')->on('area');
            });
        }

        if (!Schema::hasTable('reservasi')) {
            Schema::create('reservasi', function (Blueprint $table) {
                $table->integer('id_reservasi', true);
                $table->integer('id_meja');
                $table->string('nama_pelanggan', 100);
                $table->string('no_telepon', 20);
                $table->date('tanggal');
                $table->time('jam_mulai');
                $table->time('jam_selesai');
                $table->integer('jumlah_orang');
                $table->string('status', 20)->default('aktif');
                $table->foreign('id_meja')->references('id_meja')->on('meja');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('meja');
        Schema::dropIfExists('area');
    }
};