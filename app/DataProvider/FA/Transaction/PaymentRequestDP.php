<?php

namespace App\DataProvider\FA\Transaction;

use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\FA\PaymentRequest;
use App\Models\General\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use DB;

class PaymentRequestDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/transaction/payment-request', 'middleware' => 'auth'], function () {
            Route::get('all', [PaymentRequestDP::class, 'all']);
            Route::get('gr-ir', [PaymentRequestDP::class, 'getGrIr']);
        });
    }

    public function all(Request $request){
        $model = PaymentRequest::query()->select('fa_payment_requests.*');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('payment-request'), $model);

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
            $model = $model->whereDate('fa_payment_requests.document_date', '>=', $request->date_start);
            $model = $model->whereDate('fa_payment_requests.document_date', '<=', $request->date_end);
        }

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function getGrIr(Request $request) {
        $sql = "SELECT a.line_no, a.id, a.document_no, (a.credit - COALESCE(b.debit, 0)) grand_total, (a.credit - COALESCE(b.debit, 0)) grand_total1, COALESCE(b.debit, 0) payment_amount, a.reference, a.document_date, a.type_id, a.description_header,
                a.profit_center_id, a.cost_center_id, a.account_id, a.type_id, a.g_company_id
                FROM fa_open_items a
                LEFT JOIN (
                    SELECT s.reference_no, s.line_no_prev, sum(s.debit) debit, sum(s.credit) credit, s.g_company_id
                    FROM fa_open_items s
                    WHERE s.reference_no IS NOT NULL
                    GROUP BY s.reference_no, s.line_no_prev, s.g_company_id
                ) b ON b.reference_no = a.document_no AND b.line_no_prev = a.line_no AND b.g_company_id = a.g_company_id
                WHERE a.reference_no IS NULL
                AND a.doc_account_type in ('gr', 'sa', 'utip')
                AND a.g_company_id = '".auth()->user()->g_company_id."'";

        if(isset($request->filter)){
            foreach ($request->filter as $f => $filter) {
                if (empty($filter)) {
                    $sql .= ' and a.' . $f . " is null";
                } else {
                    $sql .= ' and a.' . $f . " = '" . $filter . "'";
                }
            }
        }

        $model = DB::select($sql);

        $datatables = Datatables::of($model)
            ->editColumn('grand_total', function ($data) {
                return number_format($data->grand_total);
            });

        return $datatables->make(true);
    }
}
