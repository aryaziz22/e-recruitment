<?php

namespace App\Http\Requests\FA\MasterData\Tax;

use App\Http\Requests\BaseFormRequest;

class NewTaxFormRequest extends BaseFormRequest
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
            'code' => 'required',
            'name' => 'required',
            'rate' => 'required',
            'fa_account_id' => 'required',
            'is_dc' => 'nullable',
            'description' => 'nullable',
            'created_by' => 'nullable',
        ];
    }
}
