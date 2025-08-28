<?php

namespace App\DataProvider\General\Md;

use App\Models\General\PartnerType;
use App\Models\General\PartnerTypeLine;
use App\Models\General\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class PartnerTypeDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/general/md/partner-type', 'middleware' => 'auth'], function () {
            Route::get('all', [PartnerTypeDP::class, 'all']);
            Route::get('type-line', [PartnerTypeDP::class, 'typeLine']);
        });
    }

    public function all(Request $request){
        $model = PartnerType::query();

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

    public function typeLine(Request $request) {
        $model = PartnerTypeLine::query()->with('partnerType', 'account', 'documentType');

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
