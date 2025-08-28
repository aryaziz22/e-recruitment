<?php

namespace App\DataProvider\MM\MasterData;

use App\Models\MM\MaterialItem;
use App\Models\MM\MaterialItemConverter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;

class MaterialItemDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/masterdata/material-item', 'middleware' => 'auth'], function () {
            Route::get('all', [MaterialItemDP::class, 'all']);
            Route::get('uom-converter', [MaterialItemDP::class, 'uomConverter']);
        });
    }

    public function all(Request $request)
    {
        $model = MaterialItem::with(['materialType', 'uom', 'expenseAccount', 'inventoryAccount', 'revenueAccount', 'materialItemConverter', 'storageProduct'])
            ->whereNull('deleted_at');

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

    public function uomConverter(Request $request)
    {
        $model = MaterialItemConverter::with('uom')->whereNull('deleted_at');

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
