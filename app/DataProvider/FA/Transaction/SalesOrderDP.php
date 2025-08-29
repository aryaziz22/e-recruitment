<?php

namespace App\DataProvider\FA\Transaction;

use App\Models\FA\SalesOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;

class SalesOrderDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/transaction/sales-order', 'middleware' => 'auth'], function () {
            Route::get('all', [SalesOrderDP::class, 'all']);
            Route::get('add-so', [SalesOrderDP::class, 'addSo']);
        });
    }

    public function all(Request $request){
        $model = SalesOrder::select(
            'fa_sales_orders.*',
        );

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('sales-order'), $model);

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

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('sales-order'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }

    public function addSo(Request $request){
        $model = SalesOrder::with('partner','salesOrderLine')
                ->where('doc_status', 'Completed')
                ->whereNull('deleted_at');

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }
}
