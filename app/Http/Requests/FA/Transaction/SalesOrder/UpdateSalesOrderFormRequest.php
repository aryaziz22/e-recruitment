<?php

namespace App\Http\Requests\FA\Transaction\SalesOrder;

use App\Http\Requests\BaseFormRequest;

class UpdateSalesOrderFormRequest extends BaseFormRequest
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
            'g_partner_id' => 'nullable',
            'alamat' => 'nullable',
            'total' => 'nullable',
            'doc_status' => 'nullable',
            'updated_by' => 'nullable',
            'salesOrderLine.*.line_no' => 'nullable',
            'salesOrderLine.*.mm_material_item_id' => 'required',
            'salesOrderLine.*.qty' => 'nullable',
            'salesOrderLine.*.mm_uom_id' => 'required',
            'salesOrderLine.*.price' => 'nullable',
            'salesOrderLine.*.amount' => 'nullable',
        ];
    }
}
