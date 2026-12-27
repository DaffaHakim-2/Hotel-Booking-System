<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel role pengguna.
     */
    public function up(): void
    {
        Schema::create('tbl_roles', function (Blueprint $table) {
            $table->id();
            $table->string('role_name', 50)->unique();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->comment('Menyimpan daftar peran pengguna dalam sistem.');
        });
    }

    /**
     * Menghapus tabel role pengguna.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_roles');
    }
};
