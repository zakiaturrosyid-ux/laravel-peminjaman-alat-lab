<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat', function (Blueprint $table): void {
            $table->id('id_alat');
            $table->string('nama_alat');
            $table->string('kategori');
            $table->unsignedInteger('jumlah_tersedia')->default(0);
            $table->string('kondisi');
            $table->string('lokasi');
            $table->index('nama_alat', 'idx_alat_nama_alat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};