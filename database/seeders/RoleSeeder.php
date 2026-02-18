<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'fakultas']);
        Role::firstOrCreate(['name' => 'departemen']);
        Role::firstOrCreate(['name' => 'admin_surat']);
        Role::firstOrCreate(['name' => 'user']);
    }
}
