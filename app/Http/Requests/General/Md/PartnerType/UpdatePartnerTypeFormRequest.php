<?php

namespace App\Http\Requests\General\Md\PartnerType;

use App\Http\Requests\BaseFormRequest;

class UpdatePartnerTypeFormRequest extends BaseFormRequest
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
            'code' => 'required',
            'name' => 'required',
            'description' => 'nullable',
            'g_company_id' => 'required',
            'account_payable_id' => 'required',
            'account_receivable_id' => 'required',
            'account_grir_id' => 'required',
            'partnerTypeLine.*.line_no' => 'nullable',
            'partnerTypeLine.*.type' => 'nullable',
            'partnerTypeLine.*.account_id' => 'nullable',
            'partnerTypeLine.*.document_type_id' => 'nullable',
        ];
    }
}
