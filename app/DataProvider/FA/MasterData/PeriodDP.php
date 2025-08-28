<?php

namespace App\DataProvider\FA\MasterData;

use App\Models\FA\Period;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class PeriodDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/masterdata/period', 'middleware' => 'auth'], function () {
            Route::get('all', [PeriodDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = Period::whereNull('deleted_at');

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

        $datatables = DataTables::of($model)
        ->editColumn('start_date', function ($model) {
            return date('Y-m-d', strtotime($model->start_date));
        })
        ->editColumn('end_date', function ($model) {
            return date('Y-m-d', strtotime($model->end_date));
        })
        ->editColumn('status', function ($model) {
            return $model->status == 1 ? 'Open' : 'Close';
        });

        return $datatables->make(true);
    }
}
