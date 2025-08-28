<?php

namespace App\DataProvider\General\Md;

use App\Models\General\DocumentType;
use App\Models\General\DocumentTypeLine;
use App\Models\General\Type;
use App\Models\General\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class DocumentTypeDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/general/md/document-type', 'middleware' => 'auth'], function () {
            Route::get('all', [DocumentTypeDP::class, 'all']);
            Route::get('type', [DocumentTypeDP::class, 'type']);
        });
    }

    public function all(Request $request){
        $model = DocumentType::query()->with('module');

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

    public function type(Request $request) {
        $model = Type::query();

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
