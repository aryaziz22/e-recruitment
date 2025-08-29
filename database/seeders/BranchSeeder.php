<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\General\Company;
use App\Models\General\Branch;

class BranchSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arrBranch = [
            ['code' => 'HOM1', 'name' => "HOMASTAS BANGKALAN"],
            ['code' => 'HOM2', 'name' => "HOMASTAS PAMEKASAN"],
            ['code' => 'LAB1', 'name' => "LABINI PAMEKASAN"],
        ];

        $arrCompany = [
            [
                'company' => 'HOMA'
            ],
            [
                'company' => 'HOMA'
            ],
            [
                'company' => 'LABI'
            ]
        ];

        foreach($arrBranch as $i=>$branch){
            $company = Company::where('code', $arrCompany[$i]['company'])->first();
            $dataBranch = [
                'code' => $branch['code'],
                'name' => $branch['name'],
                'g_company_id' => $company->id
            ];
            
            Branch::create($dataBranch);
        }
    }
}
