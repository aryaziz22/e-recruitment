<?php

namespace App\Http\Requests\MM\Transaction\PurchaseRequisition;

use App\Http\Requests\BaseFormRequest;

class NewPurchaseRequisitionFormRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'g_company_id' => 'required',
            'g_branch_id' => 'required',
            'document_no' => 'nullable',
            'document_date' => 'nullable',
            'mm_warehouse_id' => 'required',
            'document_date' => 'required',
            'description' => 'nullable',
            'grand_total' => 'nullable',
            'doc_status' => 'nullable',
            'created_by' => 'nullable',
            'purchaseRequisitionLine.*.reference' => 'nullable',
            'purchaseRequisitionLine.*.reference_id' => 'nullable',
            'purchaseRequisitionLine.*.reference_line_id' => 'nullable',
            'purchaseRequisitionLine.*.mm_item_type_id' => 'required',
            'purchaseRequisitionLine.*.mm_material_item_id' => 'required',
            'purchaseRequisitionLine.*.line_no' => 'required',
            'purchaseRequisitionLine.*.qty' => 'required|min:1',
            'purchaseRequisitionLine.*.qty_left' => 'nullable',
            'purchaseRequisitionLine.*.qty_approve' => 'nullable',
            'purchaseRequisitionLine.*.mm_uom_id' => 'nullable',
            'purchaseRequisitionLine.*.net_price' => 'nullable',
            'purchaseRequisitionLine.*.amount' => 'nullable',
            'purchaseRequisitionLine.*.description' => 'nullable',
            'purchaseRequisitionLine.*.qty_mr' => 'nullable',
        ];
    }
}
