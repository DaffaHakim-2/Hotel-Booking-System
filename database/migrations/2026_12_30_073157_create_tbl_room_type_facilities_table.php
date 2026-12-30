<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel penghubung.
     */
    public function up(): void
    {
        Schema::create('tbl_room_type_facilities', function (Blueprint $table) {
            $table->id();

            // Relasi ke tipe kamar
            $table->foreignId('room_type_id')
                ->constrained('tbl_room_types')
                ->cascadeOnDelete();

            // Relasi ke master fasilitas
            $table->foreignId('facility_id')
                ->constrained('tbl_facilities')
                ->restrictOnDelete();

            $table->timestamps();

            // Mencegah fasilitas yang sama dipasang dua kali
            $table->unique(['room_type_id', 'facility_id']);
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_room_type_facilities');
    }
};
