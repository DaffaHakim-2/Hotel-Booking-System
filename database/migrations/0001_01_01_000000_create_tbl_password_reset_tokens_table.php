<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel token reset password.
     */
    public function up(): void
    {
        Schema::create('tbl_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();

            $table->comment('Menyimpan token untuk proses reset password pengguna.');
        });
    }

    /**
     * Menghapus tabel token reset password.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_password_reset_tokens');
    }
};
