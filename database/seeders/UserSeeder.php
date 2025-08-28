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
        $arrEmployee = [
            [
                'full_name' => 'Admin Atria'
            ],
        ];

        $arrUserHasRole = [
            [
                'role' => 'SADM',
                'is_default' => true
            ]
        ];

        foreach($arrEmployee as $i => $employee){
            $createEmployee = Employee::create($employee);
            $user = [
                'name' => 'Admin Atria',
                'email' => 'info@myatria.co.id',
                'password' => "jmp@A345",
                'g_employee_id' => $createEmployee->id,
                'g_holding_id' => Holding::getFirstDocument('App\Models\General\Holding', [])->id,
                'g_company_id' => Company::getFirstDocument('App\Models\General\Company', [])->id
            ];

            $createUser = User::create($user);
            // $role = Role::where('code', $arrUserHasRole[$i]['role'])->first();

            $createUser->givePermissionTo('superadmin');
        }
    }
}
