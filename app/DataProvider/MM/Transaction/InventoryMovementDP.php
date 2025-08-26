<?php

namespace App\DataProvider\MM\Transaction;

use App\Models\MM\InventoryMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;

class InventoryMovementDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/transaction/inventory-movement', 'middleware' => 'auth'], function () {
            Route::get('all', [InventoryMovementDP::class, 'all']);
            Route::get('add-im', [InventoryMovementDP::class, 'addIm']);
        });
    }

    public function all(Request $request){
        $model = InventoryMovement::select(
            'mm_inventory_movements.*',
        )->with('warehouseFrom', 'warehouseTo')
        ->orderBy('mm_inventory_movements.created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('inventory-movement'), $model);

        if(isset($request->filter)){
            foreach ($request->filter as $key => $value) {
                if(is_array($value)){
                    $model = $model->whereIn($key, $value);
                } else {
                    $model = $model->where($key, $value);
                }
            }
        }

        $datatables = DataTables::of($model);

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('inventory-movement'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }

    public function addIm(Request $request){
        $model = InventoryMovement::with('inventoryMovementLine', 'warehouseFrom')->where('doc_status', 'Completed')
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        if(isset($request->filter)){
            foreach ($request->filter as $key => $value) {
                if(is_array($value)){
                    $model = $model->whereIn($key, $value);
                } else {
                    $model = $model->where($key, $value);
                }
            }
        }

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }
}
