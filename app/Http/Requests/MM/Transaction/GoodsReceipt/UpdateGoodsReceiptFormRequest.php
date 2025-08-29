<?php

namespace App\Http\Requests\MM\Transaction\GoodsReceipt;

use App\Http\Requests\BaseFormRequest;

class UpdateGoodsReceiptFormRequest extends BaseFormRequest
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
            'reference' => 'nullable',
            'po_reference_id' => 'nullable',
            'gi_reference_id' => 'nullable',
            'g_partner_id' => 'nullable',
            'description' => 'nullable',
            'doc_status' => 'nullable',
            'updated_by' => 'nullable',
            'goodsReceiptLine.*.line_no' => 'nullable',
            'goodsReceiptLine.*.type' => 'nullable',
            'goodsReceiptLine.*.reference' => 'required',
            'goodsReceiptLine.*.reference_line_id' => 'required',
            'goodsReceiptLine.*.reference_id' => 'required',
            'goodsReceiptLine.*.mm_material_item_id' => 'required',
            'goodsReceiptLine.*.equipment' => 'nullable',
            'goodsReceiptLine.*.qty_left' => 'nullable',
            'goodsReceiptLine.*.qty_accept' => 'nullable',
            'goodsReceiptLine.*.net_price' => 'nullable',
            'goodsReceiptLine.*.mm_uom_id' => 'nullable',
            'goodsReceiptLine.*.amount' => 'nullable',
            'goodsReceiptLine.*.mm_warehouse_id' => 'required',
            'goodsReceiptLine.*.mm_storage_id' => 'required',
            'goodsReceiptLine.*.description' => 'nullable',
        ];
    }
}
