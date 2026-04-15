<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $siswaUser = User::updateOrCreate(
            ['email' => 'siswa1@pespra.local'],
            [
                'name' => 'Siswa Demo',
                'role' => 'siswa',
                'password' => Hash::make('password123'),
            ]
        );

        Siswa::updateOrCreate(
            ['user_id' => $siswaUser->id],
            ['nisn' => 1234567890, 'kelas' => '10A']
        );

        $adminUser = User::updateOrCreate(
            ['email' => 'admin1@pespra.local'],
            [
                'name' => 'Admin Demo',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        Admin::updateOrCreate(
            ['user_id' => $adminUser->id],
            ['npsn' => 2023123456]
        );
    }
}
