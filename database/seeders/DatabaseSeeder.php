<?php

namespace Database\Seeders;

use App\Models\FA\PaymentRequest;
use App\Models\FA\SalesOrder;
use App\Models\GeneralUser;
use App\Models\MM\GoodReceipt;
use App\Models\MM\InventoryMovement;
use App\Models\MM\ItemType;
use App\Models\MM\MaterialDispose;
use App\Models\MM\MaterialRequest;
use App\Models\MM\PurchaseRequisition;
use App\Models\MM\StockOpname;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //Habis push seeder tolong dicommend aja biar gak kena duplikat primary key

        $this->call([
            // HoldingSeeder::class,
            // CompanySeeder::class,
            // BranchSeeder::class,
            // PermissionSeeder::class,
            // RoleSeeder::class,
            // UserSeeder::class,
            // RunningNumberSeeder::class,
            // PartnerTypeSeeder::class,
            // PartnerSeeder::class,
            // PeriodSeeder::class,
            // AccountSeeder::class,
            // BankSeeder::class,
            // ProfitCenterSeeder::class,
            // BankAccountSeeder::class,
            // MaterialTypeSeeder::class,
            // UomSeeder::class,
            // MaterialItemSeeder::class,
            // SettingAccountSeeder::class,
            // WarehouseSeeder::class,
            // MaterialRequestSeeder::class,
            // ItemTypeSeeder::class,
            // PurchaseRequisitionSeeder::class,
            // TaxSeeder::class,
            // PurchaseOrderSeeder::class,
            // InventoryMovementSeeder::class,
            // GoodsReceiptSeeder::class,
            // GoodsIssueSeeder::class,
            // MaterialReturnSeeder::class,
            // StockOpnameSeeder::class,
            // MaterialDisposeSeeder::class,
            // SalesOrderSeeder::class,
            // PaymentRequestSeeder::class,
            // PaymentSeeder::class,
            // ModuleSeeder::class,
            // RunningNumberSeeder::class,
            // EmployeeSeeder::class,
            // ParameterSeeder::class,
        ]);
    }
}
