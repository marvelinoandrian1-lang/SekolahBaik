<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Siswa', 'Guru', 'Petugas Sarpras', 'Admin'] as $name) {
            Role::query()->firstOrCreate(['name' => $name]);
        }
    }
}
