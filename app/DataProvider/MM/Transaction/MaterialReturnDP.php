<?php

namespace App\DataProvider\MM\Transaction;

use App\Models\MM\MaterialReturn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;

class MaterialReturnDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/transaction/material-return', 'middleware' => 'auth'], function () {
            Route::get('all', [MaterialReturnDP::class, 'all']);
            Route::get('add-mr', [MaterialReturnDP::class, 'addMr']);
        });
    }

    public function all(Request $request){
        $model = MaterialReturn::select(
            'mm_material_returns.*',
        )->orderBy('mm_material_returns.created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('material-return'), $model);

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

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('material-return'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }

    public function addMr(Request $request){
        $model = MaterialReturn::where('doc_status', 'Completed')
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
