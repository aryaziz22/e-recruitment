<?php

namespace App\DataProvider\MM\Transaction;

use App\Models\MM\GoodsIssue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;

class GoodsIssueDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/transaction/goods-issue', 'middleware' => 'auth'], function () {
            Route::get('all', [GoodsIssueDP::class, 'all']);
            Route::get('add-gi-ref-mr', [GoodsIssueDP::class, 'addGiRefMr']);
            Route::get('add-gi-ref-im', [GoodsIssueDP::class, 'addGiRefIm']);
        });
    }

    public function all(Request $request){
        $model = GoodsIssue::select(
            'mm_goods_issues.*',
        )->orderBy('mm_goods_issues.created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('goods-issue'), $model);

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

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('goods-issue'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }

    public function addGiRefMr(Request $request){
        $model = GoodsIssue::with(['goodsIssueLine' => function($query){
                    $query->with('materialRequestLine', 'inventoryMovementLine');
                }])
                ->whereHas('goodsIssueLine', function($query){
                    $query->whereRaw('coalesce(qty_left,0) - coalesce(qty_return,0) > 0');
                })
                // ->where('reference', 'material-request')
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

    public function addGiRefIm(Request $request){
        $model = GoodsIssue::with(['goodsIssueLine' => function($query){
                    $query->with('inventoryMovementLine.storageTo.warehouse');
                }])
                ->whereHas('goodsIssueLine', function($query){
                    $query->whereRaw('coalesce(qty_left,0) - coalesce(qty_return,0) > 0');
                })
                ->where('reference', 'inventory-movement')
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
