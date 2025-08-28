<?php

namespace App\Http\Requests\FA\MasterData\BankAccount;

use App\Http\Requests\BaseFormRequest;

class UpdateBankAccountFormRequest extends BaseFormRequest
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
            'g_bank_id' => 'required',
            'g_company_id' => 'nullable',
            'asset_account' => 'required',
            'clearing' => 'required',
            'no_rekening' => 'required|numeric',
            'fa_profit_center_id' => 'required',
            'description' => 'required',
        ];
    }
}
