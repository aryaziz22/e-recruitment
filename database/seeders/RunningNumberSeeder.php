<?php

namespace Database\Seeders;

use App\Models\General\Module;
use App\Models\General\RunningNumber;
use App\Models\General\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RunningNumberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $modules = [
        //     'name' => 'Material Request', 'table_name' => 'mm_material_requests'
        // ];
        // $module = Module::create($modules);

        
        $module = Module::pluck('id', 'name')->toArray();
        $user = User::first();
        $runningNumbers = [
            [
                'g_module_id' => $module['material-request'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'MR-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['purchase-requisition'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'PR-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['purchase-order'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'PO-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['goods-receipt'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'GR-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['goods-issue'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'GI-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['inventory-movement'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'IM-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['material-return'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'MRT-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['payment-request'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'PYR-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['payment'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'PY-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['billing'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'BL-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['incoming-payment'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'IP-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['general-ledger'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'GL-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
            [
                'g_module_id' => $module['petty-cash'],
                'g_company_id' => $user->g_company_id,
                'format_number' => 'PC-[$year]-[$rn:xxxxxxx]',
                'created_by' => $user->id,
            ],
        ];

        foreach ($runningNumbers as $data) {
            RunningNumber::create($data);
        }
    }
}
