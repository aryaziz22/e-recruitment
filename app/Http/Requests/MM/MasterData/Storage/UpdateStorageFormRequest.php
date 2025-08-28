<?php

namespace App\Http\Requests\MM\MasterData\Storage;

use App\Http\Requests\BaseFormRequest;

class UpdateStorageFormRequest extends BaseFormRequest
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
            'code' => 'required',
            'name' => 'required',
            'mm_warehouse_id' => 'required',
            'description' => 'nullable',
            'updated_by' => 'nullable',
        ];
    }
}
