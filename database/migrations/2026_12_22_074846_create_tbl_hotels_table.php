<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel hotel.
     */
    public function up(): void
    {
        Schema::create('tbl_hotels', function (Blueprint $table) {
            // Primary Key
            $table->id();

            // Relasi ke akun Hotel Admin
            $table->foreignId('hotel_admin_id')
                ->constrained('tbl_users')
                ->restrictOnDelete();

            // Informasi utama hotel
            $table->string('hotel_name', 150);
            $table->string('slug', 180)->unique();
            $table->text('description')->nullable();

            // Alamat hotel
            $table->text('address');
            $table->string('city', 100);
            $table->string('province', 100);
            $table->string('postal_code', 10)->nullable();
            $table->string('country', 100);

            // Koordinat lokasi hotel
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();

            // Kontak hotel
            $table->string('phone', 20)->nullable();
            $table->string('email', 255)->nullable();

            // Kategori bintang hotel
            $table->unsignedTinyInteger('star_rating')->nullable();

            // Waktu operasional hotel
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();

            // Waktu pengarsipan
            $table->timestamp('archived')->nullable();

            // Timestamp standar Laravel
            $table->timestamps();

            // Index untuk pencarian lokasi
            $table->index(['city', 'province']);

            // Keterangan tabel
            $table->comment('Menyimpan informasi hotel yang dikelola oleh Hotel Admin.');
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_hotels');
    }
};
