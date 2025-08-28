<?php

namespace App\Http\Requests\FA\MasterData\ProfitCenter;

use App\Http\Requests\BaseFormRequest;

class UpdateProfitCenterFormRequest extends BaseFormRequest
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
            'code' => 'required|unique:fa_profit_centers,code,'.$this->id,
            'parent_profit_id' => 'nullable',
            'name' => 'required',
            'is_group' => 'nullable',
        ];
    }
}
