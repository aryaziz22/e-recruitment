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
                'code' => $company['code'],
                'name' => $company['name'],
                'g_holding_id' => '01jnzs551z17n6ncsfj2ccbqfs'
                // 'g_holding_id' => $holding->id
            ];
            
            Company::create($dataCompany);
        }
    }
}
