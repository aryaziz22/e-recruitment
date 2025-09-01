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
        $companyId = \App\Models\General\Company::first()->id ?? 1;
        $arrRole = [
            ['code' => 'ADMIN', 'name' => "Admin", 'description' => "Admin aplikasi e-recruitment", 'g_company_id' => $companyId],
            ['code' => 'PELAMAR', 'name' => "Pelamar", 'description' => "User pelamar lowongan kerja", 'g_company_id' => $companyId],
        ];

        foreach($arrRole as $role){
            Role::updateOrCreate(['code' => $role['code']], [
                'name' => $role['name'],
                'description' => $role['description'],
                'g_company_id' => $role['g_company_id'],
            ]);
        }
    }
}
