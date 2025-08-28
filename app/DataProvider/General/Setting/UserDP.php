<?php

namespace App\DataProvider\General\Setting;

use App\Models\General\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use DB;
use Yajra\DataTables\DataTables;

class UserDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/general/setting/user', 'middleware' => 'auth'], function () {
            Route::get('all', [UserDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = User::with('company','branch', 'employee')->whereNull('deleted_at');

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
