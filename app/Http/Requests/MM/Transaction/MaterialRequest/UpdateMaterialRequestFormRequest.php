<?php

namespace App\Http\Requests\MM\Transaction\MaterialRequest;

use App\Http\Requests\BaseFormRequest;

class UpdateMaterialRequestFormRequest extends BaseFormRequest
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
            'type' => 'nullable',
            'delivery_point' => 'nullable',
            'location_address' => 'nullable',
            'description' => 'nullable',
            'materialRequestLine.*.reference' => 'nullable',
            'materialRequestLine.*.reference_id' => 'nullable',
            'materialRequestLine.*.reference_line_id' => 'nullable',
            'materialRequestLine.*.line_no' => 'nullable',
            'materialRequestLine.*.type' => 'nullable',
            'materialRequestLine.*.mm_warehouse_id' => 'required',
            'materialRequestLine.*.mm_storage_id' => 'required',
            'materialRequestLine.*.mm_material_item_id' => 'required',
            'materialRequestLine.*.qty' => 'nullable',
            'materialRequestLine.*.mm_uom_id' => 'required',
            'materialRequestLine.*.req_date' => 'nullable',
            'materialRequestLine.*.description' => 'nullable',
            'updated_by' => 'nullable'
        ];
    }
}
