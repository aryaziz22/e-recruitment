<?php

namespace App\DataProvider\FA\Transaction;

use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\FA\Payment;
use App\Models\General\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class PaymentDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/transaction/payment', 'middleware' => 'auth'], function () {
            Route::get('all', [PaymentDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = Payment::with('types', 'userCreated')->select('fa_payments.*');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('payment'), $model);

        if(isset($request->filter)){
            foreach ($request->filter as $key => $value) {
                if(is_array($value)){
                    $model = $model->whereIn($key, $value);
                } else {
                    $model = $model->where($key, $value);
                }
            }
        }

        if(isset($request->date_start) && isset($request->date_end)){
            $model = $model->whereDate('fa_payments.document_date', '>=', $request->date_start);
            $model = $model->whereDate('fa_payments.document_date', '<=', $request->date_end);
        }

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }
}
