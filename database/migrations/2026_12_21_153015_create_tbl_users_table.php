<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel akun pengguna.
     */
    public function up(): void
    {
        Schema::create('tbl_users', function (Blueprint $table) {
            $table->id();

            $table->foreignId('role_id')
                ->constrained('tbl_roles')
                ->restrictOnDelete();

            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('email')->unique();
            $table->string('password');

            $table->string('phone', 20)->nullable();
            $table->string('profile_image')->nullable();

            $table->timestamp('email_verified_at')->nullable();

            $table->boolean('must_change_password')->default(false);

            $table->timestamp('archived')->nullable();

            $table->timestamps();

            $table->comment('Menyimpan data akun Super Admin, Hotel Admin, dan Customer.');
        });
    }

    /**
     * Menghapus tabel akun pengguna.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_users');
    }
};
