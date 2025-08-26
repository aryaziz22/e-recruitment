<?php

namespace App\DataProvider\General\Setting;

use App\Models\General\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use DB;
use Yajra\DataTables\DataTables;

class BranchDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/general/setting/branch', 'middleware' => 'auth'], function () {
            Route::get('all', [BranchDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = Branch::with('company')->whereNull('deleted_at');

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
