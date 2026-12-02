<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_buku', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('buku_id')->unique()->constrained('buku')->cascadeOnDelete();
            $table->string('isbn', 20)->nullable()->unique();
            $table->unsignedSmallInteger('jumlah_halaman')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_buku');
    }
};