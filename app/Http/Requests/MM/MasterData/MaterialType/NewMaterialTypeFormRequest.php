<?php

namespace App\Http\Requests\MM\MasterData\MaterialType;

use App\Http\Requests\BaseFormRequest;

class NewMaterialTypeFormRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'g_company_id' => 'nullable',
            'parent_id' => 'nullable',
            'code' => 'required',
            'name' => 'required',
            'description' => 'nullable',
            'created_by' => 'nullable',
        ];
    }
}
