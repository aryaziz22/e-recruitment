<?php

namespace App\Http\Requests\MM\Setting\Margin;

use App\Http\Requests\BaseFormRequest;

class UpdateMarginFormRequest extends BaseFormRequest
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
            'mm_material_item_id' => 'required',
            'fa_tax_id' => 'nullable',
            'price_avg' => 'nullable',
            'updated_by' => 'nullable',
            'marginLine.*.line_no' => 'nullable',
            'marginLine.*.qty' => 'required',
            'marginLine.*.mm_uom_id' => 'required',
            'marginLine.*.base_price' => 'nullable',
            'marginLine.*.is_harga_jual' => 'nullable',
            'marginLine.*.tipe_margin' => 'required',
            'marginLine.*.nilai_margin' => 'nullable',
            'marginLine.*.harga_jual' => 'nullable',
            'marginLine.*.harga_final' => 'nullable',
            'marginLineExtend.*.line_no' => 'nullable',
            'marginLineExtend.*.g_branch_id' => 'nullable',
        ];
    }
}
