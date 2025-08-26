<?php

namespace App\Http\Requests\FA\Transaction\PaymentRequest;

use App\Http\Requests\BaseFormRequest;

class UpdatePaymentRequestFormRequest extends BaseFormRequest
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
            'paymentRequestLine.*.gl_account_id' => 'nullable',
            'paymentRequestLine.*.payment_amount' => 'nullable',
            'paymentRequestLine.*.amount' => 'nullable',
            'paymentRequestLine.*.total_amount' => 'nullable',
            'paymentRequestLine.*.cost_center_id' => 'nullable',
            'paymentRequestLine.*.document_date' => 'nullable',
            'paymentRequestLine.*.document_ref' => 'nullable',
            'paymentRequestLine.*.line_no' => 'nullable',
            'paymentRequestLine.*.res_id_line' => 'nullable',
            'paymentRequestLine.*.description' => 'nullable',
            'paymentRequestLine.*.type' => 'nullable',
            'paymentRequestLine.*.type_id' => 'nullable',
            'paymentRequestLine.*.tax_id' => 'nullable',
            'paymentRequestLine.*.tax_rate' => 'nullable',
            'paymentRequestLine.*.trans_type' => 'nullable',
            'paymentRequestLine.*.trans_type_id' => 'nullable',
            'paymentRequestLine.*.g_company_id' => 'nullable',
            'paymentRequestGLAccount.*.g_company_id' => 'nullable',
            'paymentRequestGLAccount.*.trans_type' => 'nullable',
            'paymentRequestGLAccount.*.account_id' => 'nullable',
            'paymentRequestGLAccount.*.profit_center_id' => 'nullable',
            'paymentRequestGLAccount.*.cost_center_id' => 'nullable',
            'paymentRequestGLAccount.*.tax_id' => 'nullable',
            'paymentRequestGLAccount.*.tax_rate' => 'nullable',
            'paymentRequestGLAccount.*.type_id' => 'nullable',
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
            'paymentRequestGLAccount.*.trans_type' => 'payment-request',
            'paymentRequestGLAccount.*.g_company_id' => auth()->user()->g_company_id,
        ]);
    }
}
