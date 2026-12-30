<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel master fasilitas.
     */
    public function up(): void
    {
        Schema::create('tbl_facilities', function (Blueprint $table) {
            $table->id();

            // Nama fasilitas
            $table->string('facility_name', 100)->unique();

            // Deskripsi fasilitas
            $table->text('description')->nullable();

            // Waktu pengarsipan
            $table->timestamp('archived')->nullable();

            $table->timestamps();

            // Index untuk pencarian fasilitas aktif
            $table->index('archived');
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_facilities');
    }
};
