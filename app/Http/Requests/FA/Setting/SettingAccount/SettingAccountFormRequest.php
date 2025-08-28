<?php

namespace App\Http\Requests\FA\Setting\SettingAccount;

use App\Http\Requests\BaseFormRequest;

class SettingAccountFormRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'account_retain' => 'required',
            'account_curryear' => 'required',
            'account_comp' => 'nullable',
            'account_movement' => 'nullable',
            'cost_center_movement' => 'nullable',
            'account_stockinprocess' => 'nullable',
            'cost_center_stockinprocess' => 'nullable',
            'account_taxdebt' => 'nullable',
            'profit_center_taxdebt' => 'nullable',
            'account_bankfee' => 'nullable',
            'cost_center_bankfee' => 'nullable',
            'account_paymentrequest_internal' => 'nullable',
            'account_paymentrequest_external' => 'nullable',
            'account_billing_internal' => 'nullable',
            'account_billing_external' => 'nullable',
            'account_grir' => 'nullable',
            'account_stockopname' => 'nullable',
            'account_materialdispose' => 'nullable',
            'g_company_id' => 'required',
        ];
    }
}
