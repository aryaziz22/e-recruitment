<?php

namespace App\Http\Requests\FA\Transaction\GeneralLedger;

use App\Http\Requests\BaseFormRequest;

class UpdateGeneralLedgerFormRequest extends BaseFormRequest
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
            'g_company_id' => 'required',
            'g_branch_id' => 'required',
            'document_no' => 'nullable',
            'document_date' => 'nullable',
            'posting_date' => 'nullable',
            'gl_type' => 'required',
            'reference' => 'nullable',
            'period_no' => 'nullable',
            'year' => 'nullable',
            'debit' => 'nullable',
            'credit' => 'nullable',
            'trans_type' => 'nullable',
            'trans_type_id' => 'nullable',
            'description' => 'nullable',
            'doc_status' => 'nullable',
            'updated_by' => 'nullable',
            'generalLedgerLine.*.account_id' => 'required',
            'generalLedgerLine.*.type' => 'nullable',
            'generalLedgerLine.*.debit' => 'same:credit',
            'generalLedgerLine.*.credit' => 'same:debit',
            'generalLedgerLine.*.cost_center_id' => 'nullable',
            'generalLedgerLine.*.profit_center_id' => 'nullable',
            'generalLedgerLine.*.assignment' => 'nullable',
            'generalLedgerLine.*.line_no' => 'nullable',
            'generalLedgerLine.*.description' => 'nullable',
            'generalLedgerLine.*.type_id' => 'nullable',
            'generalLedgerLine.*.trans_type' => 'nullable',
            'generalLedgerLine.*.trans_type_id' => 'nullable',
            'generalLedgerLine.*.doc_account_type' => 'nullable',
        ];
    }

    public function defaults() {
        return array_merge(parent::defaults(), [
            'trans_type' => 'general-ledger',
            'generalLedgerLine.*.g_company_id' => auth()->user()->g_company_id
        ]);
    }
}
