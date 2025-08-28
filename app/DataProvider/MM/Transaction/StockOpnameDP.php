<?php

namespace App\DataProvider\MM\Transaction;

use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;
use App\Models\MM\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class StockOpnameDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/transaction/stock-opname', 'middleware' => 'auth'], function () {
            Route::get('all', [StockOpnameDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = StockOpname::select(
            'mm_stock_opnames.*',
        )->with('branch', 'warehouse')
        ->orderBy('mm_stock_opnames.created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('stock-opname'), $model);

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

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('stock-opname'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }
}
