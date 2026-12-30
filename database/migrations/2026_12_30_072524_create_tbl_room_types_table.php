<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel tipe kamar.
     */
    public function up(): void
    {
        Schema::create('tbl_room_types', function (Blueprint $table) {
            $table->id();

            // Relasi ke hotel
            $table->foreignId('hotel_id')
                ->constrained('tbl_hotels')
                ->restrictOnDelete();

            // Informasi tipe kamar
            $table->string('room_type_name', 100);
            $table->text('description')->nullable();

            // Harga dasar per malam dalam Rupiah
            $table->decimal('base_price', 12, 2);

            // Kapasitas kamar
            $table->unsignedTinyInteger('max_adults');
            $table->unsignedTinyInteger('max_children')->default(0);

            // Informasi fisik dan tempat tidur
            $table->decimal('room_size', 8, 2)->nullable();
            $table->string('bed_type', 100)->nullable();

            // Waktu pengarsipan
            $table->timestamp('archived')->nullable();

            $table->timestamps();

            // Index untuk pencarian tipe kamar per hotel
            $table->index(['hotel_id', 'archived']);
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_room_types');
    }
};
