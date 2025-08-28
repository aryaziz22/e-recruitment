<?php

namespace App\Http\Requests\MM\MasterData\Uom;

use App\Http\Requests\BaseFormRequest;

class UpdateUomFormRequest extends BaseFormRequest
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
            'name' => 'required',
            'symbol' => 'required',
            'description' => 'nullable',
            'updated_by' => 'nullable',
        ];
    }
}
