<?php

namespace App\Http\Requests\MM\Transaction\MaterialDispose;

use App\Http\Requests\BaseFormRequest;

class UpdateMaterialDisposeFormRequest extends BaseFormRequest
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
            'mm_warehouse_id' => 'required',
            'description' => 'nullable',
            'doc_status' => 'nullable',
            'updated_by' => 'nullable',
            'materialDisposeLine.*.mm_material_item_id' => 'required',
            'materialDisposeLine.*.qty_stock' => 'nullable',
            'materialDisposeLine.*.qty_dispose' => 'required',
            'materialDisposeLine.*.qty_left' => 'nullable',
            'materialDisposeLine.*.mm_storage_id' => 'required',
            'materialDisposeLine.*.description' => 'nullable',
            'materialDisposeLine.*.fa_cost_center_id' => 'nullable',
        ];
    }
}
