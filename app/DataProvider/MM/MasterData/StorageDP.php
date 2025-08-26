<?php

namespace App\DataProvider\MM\MasterData;

use App\Models\MM\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class StorageDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/masterdata/storage', 'middleware' => 'auth'], function () {
            Route::get('all', [StorageDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = Storage::whereNull('deleted_at');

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
