<?php

namespace App\DataProvider\MM\Setting;

use App\Models\MM\ItemType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class ItemTypeDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/setting/item-type', 'middleware' => 'auth'], function () {
            Route::get('all', [ItemTypeDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = ItemType::whereNull('deleted_at');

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
