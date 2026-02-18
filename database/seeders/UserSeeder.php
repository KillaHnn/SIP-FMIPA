<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'username' => 'admin_server',
            'email' => null,
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Fakultas',
            'username' => 'fakultas_1',
            'email' => null,
            'password' => Hash::make('fakultas123'),
            'role' => 'fakultas',
        ]);

        User::create([
            'name' => 'Departemen',
            'username' => 'departemen_1',
            'email' => null,
            'password' => Hash::make('departemen123'),
            'role' => 'departemen',
        ]);

        User::create([
            'name' => 'User',
            'username' => 'user_1',
            'email' => 'user@.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Admin_2',
            'username' => 'admin_surat',
            'email' => null,
            'password' => Hash::make('adminsurat123'),
            'role' => 'Fakultas',
        ]);
    }
}
