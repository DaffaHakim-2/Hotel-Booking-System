<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class CreateSuperAdmin extends Command
{
    /**
     * Nama dan signature perintah Artisan.
     */
    protected $signature = 'app:create-super-admin';

    /**
     * Deskripsi perintah.
     */
    protected $description = 'Membuat akun Super Admin pertama.';

    /**
     * Menjalankan perintah.
     */
    public function handle(): int
    {
        // Pastikan role Super Admin tersedia.
        $role = Role::where('role_name', 'Super Admin')->first();

        if (!$role) {
            $this->error('Role Super Admin belum tersedia.');
            $this->line('Jalankan RoleSeeder terlebih dahulu.');

            return self::FAILURE;
        }

        // Periksa apakah akun Super Admin sudah tersedia.
        $existingAdmin = User::where('role_id', $role->id)->exists();

        if ($existingAdmin) {
            $this->error('Akun Super Admin sudah tersedia.');
            $this->line('Pembuatan akun baru dibatalkan.');

            return self::FAILURE;
        }

        // Meminta data akun.
        $firstName = trim($this->ask('Nama depan'));
        $lastName = trim($this->ask('Nama belakang'));
        $email = strtolower(trim($this->ask('Email')));

        // Validasi data dasar.
        if ($firstName === '' || $lastName === '') {
            $this->error('Nama depan dan nama belakang wajib diisi.');

            return self::FAILURE;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Format email tidak valid.');

            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Email tersebut sudah digunakan.');

            return self::FAILURE;
        }

        // Meminta password secara tersembunyi.
        $password = $this->secret('Password (minimal 12 karakter)');
        $passwordConfirmation = $this->secret('Konfirmasi password');

        if (strlen($password) < 12) {
            $this->error('Password harus memiliki minimal 12 karakter.');

            return self::FAILURE;
        }

        if ($password !== $passwordConfirmation) {
            $this->error('Konfirmasi password tidak cocok.');

            return self::FAILURE;
        }

        // Membuat akun Super Admin.
        User::create([
            'role_id' => $role->id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'password' => $password,
            'must_change_password' => false,
        ]);

        $this->newLine();
        $this->info('Akun Super Admin berhasil dibuat!');
        $this->line('Email: ' . $email);

        return self::SUCCESS;
    }
}
