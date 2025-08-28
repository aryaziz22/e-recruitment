<?php

namespace App\Http\Requests\MM\MasterData\MaterialItem;

use App\Http\Requests\BaseFormRequest;

class UpdateMaterialItemFormRequest extends BaseFormRequest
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
            'code' => 'nullable',
            'name' => 'nullable',
            'mm_material_type_id' => 'nullable',
            'material_type_code' => 'nullable',
            'mm_uom_id' => 'nullable',
            'expired_date' => 'nullable',
            'barcode' => 'nullable',
            'description' => 'nullable',
            'updated_by' => 'nullable',
            'expense_account_id' => 'required',
            'inventory_account_id' => 'required',
            'revenue_account_id' => 'required',
            'materialItemConverter.*.mm_material_item_id' => 'nullable',
            'materialItemConverter.*.mm_uom_id' => 'nullable',
            'materialItemConverter.*.qty' => 'nullable',
            'materialItemConverter.*.barcode' => 'nullable',
        ];
    }
}
