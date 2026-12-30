<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel kamar fisik.
     */
    public function up(): void
    {
        Schema::create('tbl_rooms', function (Blueprint $table) {
            $table->id();

            // Relasi ke hotel
            $table->foreignId('hotel_id')
                ->constrained('tbl_hotels')
                ->restrictOnDelete();

            // Relasi ke tipe kamar
            $table->foreignId('room_type_id')
                ->constrained('tbl_room_types')
                ->restrictOnDelete();

            // Informasi kamar fisik
            $table->string('room_number', 20);
            $table->string('floor', 20)->nullable();

            // Status operasional kamar
            $table->enum('status', [
                'active',
                'inactive',
            ])->default('active');

            // Waktu pengarsipan
            $table->timestamp('archived')->nullable();

            $table->timestamps();

            // Nomor kamar unik dalam satu hotel
            $table->unique(['hotel_id', 'room_number']);

            // Index untuk pencarian kamar berdasarkan hotel dan tipe
            $table->index(['hotel_id', 'room_type_id', 'archived']);
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_rooms');
    }
};
