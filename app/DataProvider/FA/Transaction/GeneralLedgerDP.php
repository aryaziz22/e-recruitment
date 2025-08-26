<?php

namespace App\DataProvider\FA\Transaction;

use App\Models\FA\GeneralLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;

class GeneralLedgerDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/transaction/general-ledger', 'middleware' => 'auth'], function () {
            Route::get('all', [GeneralLedgerDP::class, 'all']);
        });
    }

    public function all(Request $request){
        $model = GeneralLedger::with('userCreated')->select(
            'fa_general_ledgers.*',
        )->orderBy('created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('general-ledger'), $model);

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
            $model = $model->whereDate('document_date', '>=', $request->date_start);
            $model = $model->whereDate('document_date', '<=', $request->date_end);
        }

        $datatables = DataTables::of($model)
            ->editColumn('created_at', function($model){
                return date('Y-m-d', strtotime($model->created_at));
            })
            ->editColumn('debit', function($model){
                return number_format($model->debit);
            })
            ->editColumn('credit', function($model){
                return number_format($model->credit);
            });

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('general-ledger'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }
}
