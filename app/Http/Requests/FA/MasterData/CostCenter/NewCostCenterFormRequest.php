<?php

namespace App\Http\Requests\FA\MasterData\CostCenter;

use App\Http\Requests\BaseFormRequest;

class NewCostCenterFormRequest extends BaseFormRequest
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
            'g_branch_id' => 'nullable',
            'code' => 'required|unique:fa_cost_centers,code',
            'name' => 'required',
            'fa_profit_center_id' => 'nullable',
            'parent_cost_id' => 'nullable',
            'description' => 'nullable',
            'is_group' => 'nullable',
        ];
    }
}
