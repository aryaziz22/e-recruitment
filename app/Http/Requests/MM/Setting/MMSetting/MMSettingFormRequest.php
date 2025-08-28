<?php

namespace App\Http\Requests\MM\Setting\MMSetting;

use App\Http\Requests\BaseFormRequest;

class MMSettingFormRequest extends BaseFormRequest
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
            'valuation_override' => 'nullable',
            'cost_method' => 'required',
            'cost_method_scope' => 'required',
            'map_matacc_to_category' => 'required',
            'map_srvacc_to_category' => 'required',
        ];
    }

    public function defaults() {
        return array_merge(parent::defaults(), [
            'cost_method' => 'AVG',
            'cost_method_scope' => 2,
            'map_matacc_to_category' => 0,
            'map_srvacc_to_category' => 0,
        ]);
    }
}
