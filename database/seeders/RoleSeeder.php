<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\General\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arrRole = [
            ['code' => 'SADM', 'name' => "Super Admin", 'description' => "Super Admin bisa akses semua menu dan fitur"],
            ['code' => 'KEPP', 'name' => "Kepala Pondok", 'description' => "Kepala Pondok Pesantren PT MUBA"],
            ['code' => 'ADMH', 'name' => "Admin Homastas", 'description' => "Admin untuk akses semua menu Homastas"],
            ['code' => 'ADML', 'name' => "Admin Labini", 'description' => "Admin untuk akses semua menu Labini"],
            ['code' => 'KASH', 'name' => "Kasir Homastas", 'description' => "Kasir untuk akses aplikasi POS Homastas"],
            ['code' => 'SALL', 'name' => "Sales Labini", 'description' => "Sales untuk akses aplikasi POS Labini"],
        ];

        foreach($arrRole as $role){
            Role::create($role);
        }
    }
}
