<?php

namespace App\Http\Requests\MM\Transaction\GoodsIssue;

use App\Http\Requests\BaseFormRequest;

class NewGoodsIssueFormRequest extends BaseFormRequest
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
            'reference' => 'required',
            'request_reference_id' => 'nullable',
            'movement_reference_id' => 'nullable',
            'description' => 'nullable',
            'doc_status' => 'nullable',
            'created_by' => 'nullable',
            'goodsIssueLine.*.mm_material_item_id' => 'required',
            'goodsIssueLine.*.qty_left' => 'nullable',
            'goodsIssueLine.*.qty' => 'nullable',
            'goodsIssueLine.*.mm_uom_id' => 'nullable',
            'goodsIssueLine.*.mm_warehouse_id' => 'nullable',
            'goodsIssueLine.*.mm_storage_id' => 'nullable',
            'goodsIssueLine.*.note' => 'nullable',
            'goodsIssueLine.*.line_no' => 'nullable',
            'goodsIssueLine.*.type' => 'nullable',
            'goodsIssueLine.*.reference' => 'nullable',
            'goodsIssueLine.*.reference_id' => 'nullable',
            'goodsIssueLine.*.reference_line_id' => 'nullable',
            'goodsIssueLine.*.fa_cost_center_id' => 'required',
        ];
    }
}
