<?php

namespace App\DataProvider\FA\Setting;

use App\Models\FA\SettingAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class AccountDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/setting/account', 'middleware' => 'auth'], function () {
            Route::get('all', [AccountDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = SettingAccount::whereNull('deleted_at');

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
