<?php

namespace App\DataProvider\MM\Transaction;

use App\Models\MM\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;

class PurchaseOrderDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/transaction/purchase-order', 'middleware' => 'auth'], function () {
            Route::get('all', [PurchaseOrderDP::class, 'all']);
            Route::get('add-po', [PurchaseOrderDP::class, 'addPo']);
        });
    }

    public function all(Request $request){
        $model = PurchaseOrder::select(
            'mm_purchase_orders.*',
        )->with('partner')
        ->orderBy('mm_purchase_orders.created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('purchase-order'), $model);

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

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('purchase-order'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }

    public function addPo(Request $request){
        $model = PurchaseOrder::with('partner', 'purchaseOrderLine')
                ->whereHas('purchaseOrderLine', function($query){
                    $query->whereRaw('qty_left + qty_return > 0');
                })
                ->where('doc_status', 'Completed')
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
