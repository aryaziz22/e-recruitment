<?php

namespace App\DataProvider\General\Md;

use App\Models\General\Module;
use App\Models\General\ModuleLine;
use App\Models\General\RunningNumber;
use App\Models\General\Setting\Approval;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class ModuleDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/general/md/module', 'middleware' => 'auth'], function () {
            Route::get('all', [ModuleDP::class, 'all']);
            Route::get('non-workflow', [ModuleDP::class, 'nonWorkflow']);
            Route::get('non-running-number', [ModuleDP::class, 'nonRunningNumber']);
            Route::get('get-attribute', [ModuleDP::class, 'getAttribute']);
        });
    }

    public function all(Request $request){
        $model = Module::whereNull('deleted_at');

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

    public function nonWorkflow(Request $request) {
        $approval = Approval::whereNull('deleted_at')->company()->pluck('g_module_id')->toArray();
        $model = Module::whereNull('deleted_at')->whereNotIn('id', $approval);

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function nonRunningNumber(Request $request) {
        $rn = RunningNumber::whereNull('deleted_at')->company()->pluck('g_module_id')->toArray();
        $model = Module::whereNull('deleted_at')->whereNotIn('id', $rn);

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function getAttribute(Request $request) {
        $model = ModuleLine::query();

        if(isset($_GET['_type']) && $_GET['_type'] == 'query'){
            $model = $model->selectRaw('column_reference as select2_id, name as select2_text, table_name, column_name, column_value');
            if(isset($_GET['q'])){
                $model = $model
                    ->whereRaw("lower(name) like lower('%"  .$_GET['q'] ."%')" );
            }
        }

        if ($request->filter) {
            foreach($request->filter as $f => $filter){
                if(empty($filter)){
                    continue;
                }
                $model = $model->where('g_module_lines.'.$f, $filter);
            }
        }

        if ($request->filters) {
            foreach ($request->filters as $f => $filter) {
                if(is_array($filter)){
                    foreach($filter as $key => $filter2){
                        $keyarr = explode(".",$key);
                        $keycol = $keyarr[0];
                        $model = $model->where($f.'.' . $keycol, $filter);
                    }
                } else {
                    $model = $model->where($f, $filter);
                }
            }
            return $model->first();
        }

        $datatables = Datatables::of($model);

        return $datatables->make(true);
    }
}
