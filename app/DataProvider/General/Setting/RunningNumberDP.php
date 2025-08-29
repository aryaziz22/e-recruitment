<?php

namespace App\DataProvider\General\Setting;

use App\Models\General\RunningNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\Facades\DataTables;

class RunningNumberDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/general/setting/running-number', 'middleware' => 'auth'], function () {
            Route::get('all', [RunningNumberDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = RunningNumber::with('module')->whereNull('deleted_at');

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
