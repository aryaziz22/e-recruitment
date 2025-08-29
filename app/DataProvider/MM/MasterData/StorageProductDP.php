<?php

namespace App\DataProvider\MM\MasterData;

use App\Models\MM\StorageProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class StorageProductDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/masterdata/storage-product', 'middleware' => 'auth'], function () {
            Route::get('all', [StorageProductDP::class, 'all']);
            Route::get('groupby-material', [StorageProductDP::class, 'groupByMaterial']);
        });
    }

    public function all(Request $request)
    {
        $model = StorageProduct::with(['materialItem', 'materialType', 'warehouse', 'storage'])
            ->where('qty', '>', 0);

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
            ->filterColumn('material_item.name', function($query, $keyword) {
                $query->whereHas('materialItem', function ($q) use ($keyword) {
                    $q->where('name', 'ilike', "%{$keyword}%");
                });
            })
            ->filterColumn('material_type.name', function($query, $keyword) {
                $query->whereHas('materialItem.materialType', function ($q) use ($keyword) {
                    $q->where('name', 'ilike', "%{$keyword}%");
                });
            })
            ->filterColumn('warehouse.name', function($query, $keyword) {
                $query->whereHas('warehouse', function ($q) use ($keyword) {
                    $q->where('name', 'ilike', "%{$keyword}%");
                });
            })
            ->filterColumn('storage.name', function($query, $keyword) {
                $query->whereHas('storage', function ($q) use ($keyword) {
                    $q->where('name', 'ilike', "%{$keyword}%");
                });
            });

            return $datatables->make(true);
    }

    public function groupByMaterial()
    {
        $ids = StorageProduct::where('qty', '>', 0)
            ->selectRaw('MIN(id) as id')
            ->groupBy('mm_material_item_id')
            ->pluck('id');

        $model = StorageProduct::with('branch', 'warehouse', 'storage', 'materialItem', 'materialType')
            ->whereIn('id', $ids);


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
