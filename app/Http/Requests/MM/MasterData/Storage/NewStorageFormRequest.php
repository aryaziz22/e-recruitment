<?php

namespace App\Http\Requests\MM\MasterData\Storage;

use App\Http\Requests\BaseFormRequest;

class NewStorageFormRequest extends BaseFormRequest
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
            'code' => 'required',
            'name' => 'required',
            'mm_warehouse_id' => 'required',
            'description' => 'nullable',
            'created_by' => 'nullable',
        ];
    }
}
