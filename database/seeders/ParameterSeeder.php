<?php

namespace Database\Seeders;

use App\Models\General\Company;
use App\Models\General\Parameter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::get();
        $data = [
            // [
            //     "param_code" => "material-request", "param_name" => "Material Request",
            // ],
            // [
            //     "param_code" => "purchase-requisition", "param_name" => "Purchase Requisition",
            // ],
            // [
            //     "param_code" => "purchase-order", "param_name" => "Purchase Order",
            // ],
            // [
            //     "param_code" => "goods-issue", "param_name" => "Goods Issue",
            // ],
            // [
            //     "param_code" => "goods-receipt", "param_name" => "Goods Receipt",
            // ],
            // [
            //     "param_code" => "inventory-movement", "param_name" => "Inventory Movement",
            // ],
            // [
            //     "param_code" => "transfer-stock", "param_name" => "Transfer Stock",
            // ],
            // [
            //     "param_code" => "material-return", "param_name" => "Material Return",
            // ],
            // [
            //     "param_code" => "stock-opname", "param_name" => "Stock Opname",
            // ],
            // [
            //     "param_code" => "material-dispose", "param_name" => "Stock Opname",
            // ],
            // [
            //     "param_code" => "po-return", "param_name" => "Purchase Order Return",
            // ],
            // [
            //     "param_code" => "service-acceptance", "param_name" => "Service Acceptance",
            // ],
            // [
            //     "param_code" => "sales-order", "param_name" => "Sales Order",
            // ],
            // [
            //     "param_code" => "sales-return", "param_name" => "Sales Return",
            // ],
            // [
            //     "param_code" => "payment-request", "param_name" => "payment-request",
            // ],
            // [
            //     "param_code" => "payment", "param_name" => "Payment",
            // ],
            // [
            //     "param_code" => "billing", "param_name" => "Billing",
            // ],
            // [
            //     "param_code" => "petty-cash", "param_name" => "Petty Cash",
            // ],
            // [
            //     "param_code" => "incoming-payment", "param_name" => "Incoming Payment",
            // ],
            // [
            //     "param_code" => "general-ledger", "param_name" => "General Ledger",
            // ],
        ];
        foreach ($data as $key => $item) {
            foreach ($companies as $index => $company) {
                $item["g_company_id"] = $company->id;
                Parameter::create($item);
            }
        }
    }
}
