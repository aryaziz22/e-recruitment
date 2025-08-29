<?php

namespace App\DataProvider\FA\MasterData;

use App\Models\FA\ProfitCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class ProfitCenterDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/masterdata/profit-center', 'middleware' => 'auth'], function () {
            Route::get('all', [ProfitCenterDP::class, 'all']);
            Route::get('is-group', [ProfitCenterDP::class, 'isGroup']);
            Route::get('is-not-group', [ProfitCenterDP::class, 'isNotGroup']);
        });
    }

    public function all(Request $request){
        $model = ProfitCenter::whereNull('deleted_at');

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
        $model = ProfitCenter::query()->group()->company();
        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function isNotGroup(Request $request){
        $model = ProfitCenter::query()->notgroup()->company();
        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }
}
