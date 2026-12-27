<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pengajuan pendaftaran hotel.
     */
    public function up(): void
    {
        Schema::create('tbl_hotel_applications', function (Blueprint $table) {
            // Primary Key
            $table->id();

            // Customer yang mengajukan pendaftaran hotel
            $table->foreignId('applicant_id')
                ->constrained('tbl_users')
                ->restrictOnDelete();

            // Informasi hotel yang diajukan
            $table->string('hotel_name', 150);
            $table->text('description')->nullable();

            // Alamat hotel
            $table->text('address');
            $table->string('city', 100);
            $table->string('province', 100);
            $table->string('postal_code', 10)->nullable();
            $table->string('country', 100);

            // Informasi kontak hotel
            $table->string('phone', 20)->nullable();
            $table->string('email', 255)->nullable();

            // Status pengajuan
            $table->string('status', 30)->default('pending');

            // Catatan pemeriksaan
            $table->text('revision_notes')->nullable();
            $table->text('rejection_reason')->nullable();

            // Super Admin yang memeriksa pengajuan
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('tbl_users')
                ->restrictOnDelete();

            // Waktu pemeriksaan
            $table->timestamp('reviewed_at')->nullable();

            // Waktu pengarsipan
            $table->timestamp('archived')->nullable();

            // Timestamp standar Laravel
            $table->timestamps();

            // Index untuk kebutuhan pencarian dan filter
            $table->index('status');
            $table->index('applicant_id');

            // Keterangan tabel
            $table->comment('Menyimpan pengajuan pendaftaran hotel dari Customer.');
        });
    }

    /**
     * Menghapus tabel ketika migration dibatalkan.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_hotel_applications');
    }
};
