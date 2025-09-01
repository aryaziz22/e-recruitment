<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\General\Company;
use App\Models\General\Holding;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pastikan holding PTMG ada
        $holdingPTMG = Holding::firstOrCreate(
            ['code' => 'PTMG'],
            ['name' => 'PT MUBA GROUP', 'description' => 'Holding utama PT MUBA GROUP']
        );
        $arrCompany = [
            ['code' => 'HOMA', 'name' => "HOMASTAS"],
            ['code' => 'LABI', 'name' => "LABINI"],
        ];

        $arrHolding = [
            [
                'holding' => 'PTMG'
            ],
            [
                'holding' => 'PTMG'
            ]
        ];

        foreach($arrCompany as $i=>$company){
            $holding = Holding::where('code', $arrHolding[$i]['holding'])->first();
            $dataCompany = [
                'name' => $company['name'],
                'g_holding_id' => $holding ? $holding->id : null,
            ];
            Company::updateOrCreate(['code' => $company['code']], $dataCompany);
        }
    }
}
