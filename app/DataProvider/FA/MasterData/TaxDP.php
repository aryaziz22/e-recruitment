<?php

namespace App\DataProvider\FA\MasterData;

use App\Models\FA\Tax;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use DB;
use Yajra\DataTables\DataTables;

class TaxDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/masterdata/tax', 'middleware' => 'auth'], function () {
            Route::get('all', [TaxDP::class, 'all']);
            Route::get('sales', [TaxDP::class, 'sales']);
            Route::get('purchase', [TaxDP::class, 'purchase']);
        });
    }

    public function all(Request $request){
        $model = Tax::whereNull('deleted_at');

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

    public function sales(Request $request)
    {
        $model = Tax::query();

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function purchase(Request $request)
    {
        $model = Tax::query();

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }
}
