<?php

namespace App\DataProvider\General\Md;

use App\Models\General\Bank;
use App\Models\General\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class BankDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/general/md/bank', 'middleware' => 'auth'], function () {
            Route::get('all', [BankDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = Bank::whereNull('deleted_at');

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
