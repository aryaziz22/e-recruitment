<?php

namespace App\DataProvider\General;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Yajra\DataTables\DataTables;

class TableDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/general/table', 'middleware' => 'auth'], function () {
            Route::get('get-table', [TableDP::class, 'getTable']);
            Route::get('get-column', [TableDP::class, 'getColumnDT']);
            Route::get('get-columns', [TableDP::class, 'getColumn']);
            Route::get('get-detail', [TableDP::class, 'getDetail']);
        });
    }

    public function getTable(Request $request){
        $sql = "select table_name id, table_name text from information_schema.tables where table_schema = 'public' and table_type = 'BASE TABLE' and table_name <> 'migrations' ";

        if(isset($request->term)){
            $sql .= " and table_name like '%{$request->term}%'";
        }
        $model = DB::select($sql);

        return (object) [
            'data' => $model
        ];
    }

    public function getColumnDT(Request $request){
        $sql = "select column_name, data_type, character_maximum_length from information_schema.columns where table_schema = 'public'";
        if(isset($request->filter)){
            $sql .= " and table_name = '{$request->filter["table_name"]}' ";
        }
        $model = DB::select($sql);

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function getDetail(Request $request) {
        $model = DB::table($request->table_name);
        if(Schema::hasColumn($request->table_name, 'g_company_id')){
            $model->where('g_company_id', auth()->user()->g_company_id);
        }

        if(Schema::hasColumn($request->table_name, 'deleted_at')){
            $model->whereNull('deleted_at');
        }

        $datatables = Datatables::of($model);

        return $datatables->make(true);
    }

    public function getColumn(Request $request){
        $listColumn = DB::table(DB::raw('information_schema.columns'))->select('column_name')
        ->where('table_schema', 'public')
        ->whereRaw('lower(table_name) = lower(\''.$request->table_name.'\')')
        ->pluck('column_name')->toArray();

        return $listColumn;
    }
}
