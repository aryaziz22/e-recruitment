<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\General\Module;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $arrData = [
            [
                'name' => "material-request",
                'table_name' => "mm_material_requests",
                'description' => "Material Request",
            ],
            [
                'name' => "purchase-requisition",
                'table_name' => "mm_purchase_requisitions",
                'description' => "Purchase Requisition",
            ],
            [
                'name' => "purchase-order",
                'table_name' => "mm_purchase_orders",
                'description' => "Purchase Order",
            ],
            [
                'name' => "goods-receipt",
                'table_name' => "mm_goods_receipts",
                'description' => "Goods Receipt",
            ],
            [
                'name' => "goods-issue",
                'table_name' => "mm_goods_issues",
                'description' => "Goods Issue",
            ],
            [
                'name' => "inventory-movement",
                'table_name' => "mm_inventory_movements",
                'description' => "Inventory Movement",
            ],
            [
                'name' => "material-return",
                'table_name' => "mm_material_returns",
                'description' => "Material Return",
            ],
            [
                'name' => "payment-request",
                'table_name' => "fa_payment_requests",
                'description' => "Payment Request",
            ],
            [
                'name' => "payment",
                'table_name' => "fa_payments",
                'description' => "Payment",
            ],
            [
                'name' => "billing",
                'table_name' => "fa_billings",
                'description' => "Billing",
            ],
            [
                'name' => "incoming-payment",
                'table_name' => "fa_incoming_payments",
                'description' => "Incoming Payment",
            ],
            [
                'name' => "general-ledger",
                'table_name' => "fa_general_ledgers",
                'description' => "General Ledger",
            ],
            [
                'name' => "petty-cash",
                'table_name' => "fa_petty_cashs",
                'description' => "Petty Cash",
            ],

        ];

        foreach ($arrData as $data) {
            Module::create($data);
        }
    }
}
