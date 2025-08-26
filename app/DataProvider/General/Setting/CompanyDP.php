<?php

namespace App\DataProvider\General\Setting;

use App\Models\General\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class CompanyDP
{
    public function route_web()
    {
        Route::group(['prefix' => 'dp/general/setting/company', 'middleware' => 'auth'], function () {
            Route::get('all', [CompanyDP::class, 'all']);
            Route::get('all-select', [CompanyDP::class, 'allSelect']);
        });
    }

    public function all(Request $request)
    {
        $model = Company::whereNull('deleted_at');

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

    public function allSelect(Request $request)
    {
        $model = Company::whereNull('deleted_at')
            ->selectRaw('id, name as text');

        if ($request->term) {
            $model->where('name', 'like', '%' . strtoupper($request->term) . '%');
        }

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }
}
