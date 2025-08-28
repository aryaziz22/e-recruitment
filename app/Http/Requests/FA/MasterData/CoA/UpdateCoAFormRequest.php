<?php

namespace App\Http\Requests\FA\MasterData\CoA;

use App\Http\Requests\BaseFormRequest;

class UpdateCoAFormRequest extends BaseFormRequest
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
            'g_company_id' => 'nullable',
            'parent_id' => 'nullable',
            'code' => 'required',
            'name' => 'required',
            'group' => 'required',
            'type' => 'required',
            'recount_account' => 'nullable',
            'description' => 'nullable',
            'is_open_item' => 'nullable',
            'is_petty' => 'nullable',
            'is_summary' => 'nullable',
        ];
    }
}
