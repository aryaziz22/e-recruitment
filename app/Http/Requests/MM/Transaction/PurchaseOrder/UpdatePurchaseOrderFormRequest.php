<?php

namespace App\Http\Requests\MM\Transaction\PurchaseOrder;

use App\Http\Requests\BaseFormRequest;

class UpdatePurchaseOrderFormRequest extends BaseFormRequest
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
            'g_partner_id' => 'required',
            'fa_tax_id' => 'nullable',
            'payment_term' => 'nullable',
            'delivery_point' => 'nullable',
            'location_address' => 'nullable',
            'description' => 'nullable',
            'before_tax' => 'nullable',
            'after_tax' => 'nullable',
            'doc_status' => 'nullable',
            'updated_by' => 'nullable',
            'purchaseOrderLine.*.line_no' => 'nullable',
            'purchaseOrderLine.*.reference' => 'nullable',
            'purchaseOrderLine.*.reference_id' => 'nullable',
            'purchaseOrderLine.*.reference_line_id' => 'nullable',
            'purchaseOrderLine.*.fa_account_id' => 'required',
            'purchaseOrderLine.*.fa_cost_center_id' => 'required',
            'purchaseOrderLine.*.mm_item_type_id' => 'required',
            'purchaseOrderLine.*.mm_material_item_id' => 'required',
            'purchaseOrderLine.*.qty_left' => 'nullable',
            'purchaseOrderLine.*.qty' => 'required',
            'purchaseOrderLine.*.mm_uom_id' => 'nullable',
            'purchaseOrderLine.*.net_price' => 'nullable',
            'purchaseOrderLine.*.amount' => 'nullable',
            'purchaseOrderLine.*.mm_warehouse_id' => 'required',
            'purchaseOrderLine.*.description' => 'nullable',
        ];
    }
}
