<?php

namespace App\Http\Requests\MM\Transaction\MaterialReturn;

use App\Http\Requests\BaseFormRequest;

class UpdateMaterialReturnFormRequest extends BaseFormRequest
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
            'mm_goods_issue_id' => 'required',
            'description' => 'nullable',
            'doc_status' => 'nullable',
            'updated_by' => 'nullable',
            'materialReturnLine.*.line_no' => 'nullable',
            'materialReturnLine.*.type' => 'nullable',
            'materialReturnLine.*.reference' => 'required',
            'materialReturnLine.*.reference_line_id' => 'required',
            'materialReturnLine.*.reference_id' => 'required',
            'materialReturnLine.*.mm_material_item_id' => 'required',
            'materialReturnLine.*.qty_gi' => 'nullable',
            'materialReturnLine.*.qty' => 'nullable',
            'materialReturnLine.*.mm_uom_id' => 'nullable',
            'materialReturnLine.*.mm_warehouse_id' => 'nullable',
            'materialReturnLine.*.mm_storage_id' => 'nullable',
            'materialReturnLine.*.description' => 'nullable',
        ];
    }
}
