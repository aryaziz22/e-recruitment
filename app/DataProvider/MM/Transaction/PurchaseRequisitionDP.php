<?php

namespace App\DataProvider\MM\Transaction;

use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;
use App\Models\MM\PurchaseRequisition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class PurchaseRequisitionDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/transaction/purchase-requisition', 'middleware' => 'auth'], function () {
            Route::get('all', [PurchaseRequisitionDP::class, 'all']);
            Route::get('add-pr', [PurchaseRequisitionDP::class, 'addPr']);
        });
    }

    public function all(Request $request){
        $model = PurchaseRequisition::select(
            'mm_purchase_requisitions.*',
        )->with('branch', 'warehouse')
        ->orderBy('mm_purchase_requisitions.created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('purchase-requisition'), $model);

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

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('purchase-requisition'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }

    public function addPr(Request $request){
        $model = PurchaseRequisition::with('warehouse', 'branch', 'purchaseRequisitionLine')
                ->whereHas('purchaseRequisitionLine', function($query){
                    $query->where('qty_left', '>', 0);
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
