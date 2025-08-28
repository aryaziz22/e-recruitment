<?php

namespace App\Http\Requests\FA\Setting\SettingConsolidationAccount;

use App\Http\Requests\BaseFormRequest;

class NewConsolidationAccountFormRequest extends BaseFormRequest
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
        ];
    }
}
