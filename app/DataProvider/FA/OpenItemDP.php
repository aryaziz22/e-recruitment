<?php

namespace App\DataProvider\FA;

use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\FA\Payment;
use App\Models\General\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;
use DB;

class OpenItemDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/open-item', 'middleware' => 'auth'], function () {
            Route::get('payment', [OpenItemDP::class, 'payment']);
        });
    }

    public function payment(Request $request){
        $sql = "SELECT
                a.line_no,
                a.id,
                a.document_no,
                a.document_date,
                (a.credit - a.debit) grand_total1,
                (a.credit - a.debit) grand_total,
                0 withholding_amount,
                COALESCE(pc.debit,0) - COALESCE(wc.wht_payment,0) - COALESCE(wo.wht_payment,0) + COALESCE(po.payment,0) payment_amount,
                (a.credit - a.debit) - (COALESCE(pc.debit,0) + COALESCE(wc.wht_payment,0) + COALESCE(wo.wht_payment,0) + COALESCE(po.payment,0)) insufficient_amount,
                a.type_id customer,
                a.reference,
                a.profit_center_id,
                a.cost_center_id,
                a.account_id,
                a.type_id,
                a.g_company_id,
                a.description_header,
                COALESCE(ap.rek_bank, a.rek_bank) rek_bank
            -- Source Document Open Item
            FROM fa_open_items a
            -- Completed Payment Doc
            LEFT JOIN (
                SELECT reference_no, line_no_prev, g_company_id, sum(debit) debit, sum(credit) credit
                FROM fa_open_items
                WHERE reference_no IS NOT NULL
                GROUP BY reference_no, line_no_prev, g_company_id
            ) pc ON (pc.reference_no = a.document_no AND pc.line_no_prev = a.line_no AND pc.g_company_id = a.g_company_id)
            -- Not Completed Payment Doc
            LEFT JOIN (
                SELECT a.g_company_id, a.document_ref, a.res_id_line, sum(total_amount) total_amount
                FROM fa_payment_lines a, fa_payments b
                WHERE a.fa_payment_id = b.id AND b.g_company_id = a.g_company_id AND b.doc_status NOT IN ('Completed', 'Void')
                GROUP BY g_company_id, document_ref, res_id_line
            ) po ON (po.document_ref = a.document_no AND po.res_id_line = a.line_no AND po.g_company_id = a.g_company_id)
            -- Completed Withholding Tax Payment Amount
            LEFT JOIN (
                SELECT a.g_company_id, a.document_ref, a.res_id_line, sum(withholding_amount) wht_payment
                FROM fa_payment_lines a, fa_payments b
                WHERE a.fa_payment_id = b.id AND b.g_company_id = a.g_company_id AND b.doc_status IN ('Completed')
                GROUP BY g_company_id, document_ref, res_id_line
            ) wc ON (wc.document_ref = a.document_no AND wc.res_id_line = a.line_no AND wc.g_company_id = a.g_company_id)
            -- Not Withholding Payment Amount
            LEFT JOIN (
                SELECT a.g_company_id, a.document_ref, a.res_id_line, sum(withholding_amount) wht_payment
                FROM fa_payment_lines a, fa_payments b
                WHERE a.fa_payment_id = b.id AND b.g_company_id = a.g_company_id AND b.doc_status NOT IN ('Completed', 'Void') AND b.deleted_at IS NULL
                GROUP BY g_company_id, document_ref, res_id_line
            ) wo ON (wo.document_ref = a.document_no AND wo.res_id_line = a.line_no AND wo.g_company_id = a.g_company_id)
            -- Withholding Tax Amount (seharusnya dari table fa_withholding, sekarang belum ada)
            LEFT JOIN (
                SELECT document_no, g_company_id, rek_bank
                FROM fa_payment_requests
            ) ap ON (ap.document_no = a.document_no AND ap.g_company_id = a.g_company_id)
            WHERE a.reference_no IS NULL AND (a.type = 'vendor' OR a.type = 'bank' OR a.type = 'gl') AND (a.doc_account_type = 'hutang' OR a.doc_account_type = 'um') AND a.g_company_id = '".auth()->user()->g_company_id."'";

        if ($request->filter) {
            foreach ($request->filter as $f => $filter) {
                if (empty($filter)) {
                    $sql .= ' and a.' . $f . " is null";
                } else {
                    $sql .= ' and a.' . $f . " = '" . $filter . "'";
                }
            }
        }

        $model = DB::select($sql);

        $datatables = DataTables::of($model)
            ->editColumn('grand_total1', function ($data) {
                return number_format($data->grand_total1);
            });

        return $datatables->make(true);
    }
}
