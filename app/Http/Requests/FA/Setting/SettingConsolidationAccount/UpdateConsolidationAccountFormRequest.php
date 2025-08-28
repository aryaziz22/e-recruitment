<?php

namespace App\Http\Requests\FA\Setting\SettingConsolidationAccount;

use App\Http\Requests\BaseFormRequest;

class UpdateConsolidationAccountFormRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fa_consolidation_id' => 'required',
            'account_holding' => 'required',
            'account_company' => 'required',
        ];
    }
}
