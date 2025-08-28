<?php

namespace App\Http\Requests\FA\Transaction\Payment;

use App\Http\Requests\BaseFormRequest;

class UpdatePaymentFormRequest extends BaseFormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => 'required',
            'g_company_id' => 'nullable',
            'g_branch_id' => 'nullable',
            'document_no' => 'nullable',
            'document_date' => 'nullable',
            'posting_date' => 'nullable',
            'due_date' => 'nullable',
            'type' => 'required',
            'reference' => 'nullable',
            'g_partner_id' => 'nullable',
            'g_employee_id' => 'nullable',
            'faktur_pajak' => 'nullable',
            'grand_total' => 'nullable',
            'amount' => 'nullable',
            'description' => 'nullable',
            'note' => 'nullable',
            'rek_bank' => 'nullable',
            'created_by' => 'nullable',
            'paymentLine.*.gl_account_id' => 'nullable',
            'paymentLine.*.payment_amount' => 'nullable',
            'paymentLine.*.amount' => 'nullable',
            'paymentLine.*.total_amount' => 'nullable',
            'paymentLine.*.cost_center_id' => 'nullable',
            'paymentLine.*.document_date' => 'nullable',
            'paymentLine.*.document_ref' => 'nullable',
            'paymentLine.*.line_no' => 'nullable',
            'paymentLine.*.res_id_line' => 'nullable',
            'paymentLine.*.description' => 'nullable',
            'paymentLine.*.type' => 'nullable',
            'paymentLine.*.type_id' => 'nullable',
            'paymentLine.*.tax_id' => 'nullable',
            'paymentLine.*.tax_rate' => 'nullable',
            'paymentLine.*.trans_type' => 'nullable',
            'paymentLine.*.trans_type_id' => 'nullable',
            'paymentLine.*.g_company_id' => 'nullable',
            'paymentRequestGLAccount.*.g_company_id' => 'nullable',
            'paymentRequestGLAccount.*.account_id' => 'nullable',
            'paymentRequestGLAccount.*.profit_center_id' => 'nullable',
            'paymentRequestGLAccount.*.cost_center_id' => 'nullable',
            'paymentRequestGLAccount.*.tax_id' => 'nullable',
            'paymentRequestGLAccount.*.tax_rate' => 'nullable',
            'paymentRequestGLAccount.*.type_id' => 'nullable',
            'paymentRequestGLAccount.*.trans_type' => 'nullable',
            'paymentRequestGLAccount.*.type' => 'nullable',
            'paymentRequestGLAccount.*.ref_doc_type' => 'nullable',
            'paymentRequestGLAccount.*.ref_doc_no' => 'nullable',
            'paymentRequestGLAccount.*.line_no' => 'nullable',
            'paymentRequestGLAccount.*.debit' => 'nullable',
            'paymentRequestGLAccount.*.credit' => 'nullable',
            'paymentRequestGLAccount.*.reference' => 'nullable',
            'paymentRequestGLAccount.*.description' => 'nullable',
        ];
    }

    public function defaults() {
        return array_merge(parent::defaults(), [
            'paymentRequestLine.*.g_company_id' => auth()->user()->g_company_id,
            'paymentRequestGLAccount.*.trans_type' => 'payment',
            'paymentRequestGLAccount.*.g_company_id' => auth()->user()->g_company_id,
        ]);
    }
}
