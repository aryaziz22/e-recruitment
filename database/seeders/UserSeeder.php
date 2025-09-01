<?php

namespace Database\Seeders;

use App\Models\General\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\General\Employee;
use App\Models\General\Holding;
use App\Models\General\User;
use App\Models\General\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        $adminUser = [
            'name' => 'Admin ERecruitment',
            'number' => 'ADM001',
            'email' => 'admin@erecruitment.test',
            'password' => bcrypt('admin123'),
        ];
        $admin = User::create($adminUser);
        $adminRole = Role::where('code', 'ADMIN')->first();
        DB::table('g_user_has_roles')->insert([
            'g_user_id' => $admin->id,
            'g_role_id' => $adminRole->id,
            'is_default' => 1,
            'model_type' => 'App\\Models\\General\\User',
        ]);

        // Pelamar user
        $pelamarUser = [
            'name' => 'Pelamar Satu',
            'number' => 'PEL001',
            'email' => 'pelamar@erecruitment.test',
            'password' => bcrypt('pelamar123'),
        ];
        $pelamar = User::create($pelamarUser);
        $pelamarRole = Role::where('code', 'PELAMAR')->first();
        DB::table('g_user_has_roles')->insert([
            'g_user_id' => $pelamar->id,
            'g_role_id' => $pelamarRole->id,
            'is_default' => 1,
            'model_type' => 'App\\Models\\General\\User',
        ]);
    }
}
