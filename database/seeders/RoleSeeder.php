<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Menambahkan tiga role awal ke database.
     */
    public function run(): void
    {
        $roles = [
            [
                'role_name' => 'Super Admin',
                'description' => 'Mengelola seluruh platform Hotel Booking System.',
            ],
            [
                'role_name' => 'Hotel Admin',
                'description' => 'Mengelola hotel dan operasional pemesanan hotel yang ditugaskan.',
            ],
            [
                'role_name' => 'Customer',
                'description' => 'Mencari hotel dan melakukan pemesanan kamar.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['role_name' => $role['role_name']],
                ['description' => $role['description']]
            );
        }
    }
}
