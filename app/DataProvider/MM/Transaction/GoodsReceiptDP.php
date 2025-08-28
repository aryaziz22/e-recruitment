<?php

namespace App\DataProvider\MM\Transaction;

use App\Models\MM\GoodsReceipt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;

class GoodsReceiptDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/transaction/goods-receipt', 'middleware' => 'auth'], function () {
            Route::get('all', [GoodsReceiptDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = GoodsReceipt::select(
            'mm_goods_receipts.*',
        )->orderBy('mm_goods_receipts.created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('goods-receipt'), $model);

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

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('goods-receipt'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }
}
