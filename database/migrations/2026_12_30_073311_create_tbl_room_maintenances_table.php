<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_room_maintenances', function (Blueprint $table) {
            $table->id();

            // Relasi ke kamar fisik
            $table->foreignId('room_id')
                ->constrained('tbl_rooms')
                ->restrictOnDelete();

            // Periode pemeliharaan
            $table->date('start_date');
            $table->date('end_date');

            // Keterangan pemeliharaan
            $table->text('description')->nullable();

            // Waktu pengarsipan
            $table->timestamp('archived')->nullable();

            $table->timestamps();

            // Index untuk pencarian jadwal pemeliharaan kamar
            $table->index(['room_id', 'start_date', 'end_date']);
            $table->index('archived');
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_room_maintenances');
    }
};
