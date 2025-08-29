<?php

namespace App\DataProvider\General\Md;

use App\Models\General\Employee;
use App\Models\General\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class EmployeeDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/general/md/employee', 'middleware' => 'auth'], function () {
            Route::get('all', [EmployeeDP::class, 'all']);
            Route::get('all-not-user', [EmployeeDP::class, 'allNotUser']);
        });
    }

    public function all(Request $request){
        $model = Employee::whereNull('deleted_at');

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

    public function allNotUser(Request $request) {
        $user = User::get()->pluck('g_employee_id');
        $model = Employee::whereNull('deleted_at')
            ->whereNotIn('id', $user);

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }
}
