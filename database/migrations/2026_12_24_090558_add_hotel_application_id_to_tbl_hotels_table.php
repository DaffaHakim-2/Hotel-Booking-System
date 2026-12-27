<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan relasi hotel dengan pengajuan asal.
     */
    public function up(): void
    {
        Schema::table('tbl_hotels', function (Blueprint $table) {
            $table->foreignId('hotel_application_id')
                ->nullable()
                ->after('hotel_admin_id')
                ->constrained('tbl_hotel_applications')
                ->restrictOnDelete();

            $table->unique('hotel_application_id');
        });
    }

    /**
     * Membatalkan perubahan migration.
     */
    public function down(): void
    {
        Schema::table('tbl_hotels', function (Blueprint $table) {
            $table->dropUnique(['hotel_application_id']);
            $table->dropForeign(['hotel_application_id']);
            $table->dropColumn('hotel_application_id');
        });
    }
};
