<?php

namespace App\DataProvider\FA\MasterData;

use App\Models\FA\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use DB;
use Yajra\DataTables\DataTables;

class AccountDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/masterdata/account', 'middleware' => 'auth'], function () {
            Route::get('all', [AccountDP::class, 'all']);
            Route::get('not-summary', [AccountDP::class, 'notSummary']);
            Route::get('summary', [AccountDP::class, 'summary']);
            Route::get('all-notrecount', [AccountDP::class, 'allNotrecount']);
            Route::get('all-recount', [AccountDP::class, 'allRecount']);
        });
    }

    public function all(Request $request){
        $model = Account::query()->orderBy('code', 'asc');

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

    public function notSummary(Request $request){
        $model = Account::query()->notsummary();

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

    public function summary(Request $request){
        $model = Account::query()->summary();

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

    public function allNotrecount(Request $request){
        $model = Account::query()->notsummary()->notrecount();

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

    public function allRecount(Request $request){
        $model = Account::query()->notsummary()->recount();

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
