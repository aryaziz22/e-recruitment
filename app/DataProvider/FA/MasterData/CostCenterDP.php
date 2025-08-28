<?php

namespace App\DataProvider\FA\MasterData;

use App\Models\FA\CostCenter;
use App\Models\General\BranchLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class CostCenterDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/masterdata/cost-center', 'middleware' => 'auth'], function () {
            Route::get('all', [CostCenterDP::class, 'all']);
            Route::get('is-group', [CostCenterDP::class, 'isGroup']);
            Route::get('not-group', [CostCenterDP::class, 'notGroup']);
            Route::get('is-branch', [CostCenterDP::class, 'isBranch']);
        });
    }

    public function all(Request $request){
        $model = CostCenter::with('profit_center','company')->whereNull('deleted_at')->company();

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

    public function isGroup(Request $request){
        $model = CostCenter::with('profit_center')->where('is_group', 1)->whereNull('deleted_at')->company();
        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function notGroup(Request $request){
        $model = CostCenter::with('profit_center')->notgroup()->company();

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function isBranch(Request $request){
        $model = BranchLine::with('branch', 'costCenter')->where('g_branch_id', auth()->user()->g_branch_id)->whereNull('deleted_at');
        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }
}
