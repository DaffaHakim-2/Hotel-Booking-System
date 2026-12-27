<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration.
     */
    public function up(): void
    {
        Schema::create('tbl_hotel_images', function (Blueprint $table) {
            $table->id();

            // Relasi ke hotel
            $table->foreignId('hotel_id')
                ->constrained('tbl_hotels')
                ->cascadeOnDelete();

            // Informasi foto
            $table->string('image_path');
            $table->string('image_caption')->nullable();
            $table->boolean('is_primary')->default(false);

            // Arsip dan timestamps
            $table->timestamp('archived')->nullable();
            $table->timestamps();

            // Index
            $table->index(['hotel_id', 'archived']);
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_hotel_images');
    }
};
