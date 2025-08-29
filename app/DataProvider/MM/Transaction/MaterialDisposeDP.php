<?php

namespace App\DataProvider\MM\Transaction;

use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;
use App\Models\MM\MaterialDispose;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class MaterialDisposeDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/transaction/material-dispose', 'middleware' => 'auth'], function () {
            Route::get('all', [MaterialDisposeDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = MaterialDispose::select(
            'mm_material_disposes.*',
        )->with('branch', 'warehouse')
        ->orderBy('mm_material_disposes.created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('material-dispose'), $model);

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

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('material-dispose'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }
}
