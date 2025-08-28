<?php

namespace App\Http\Requests\MM\MasterData\Warehouse;

use App\Http\Requests\BaseFormRequest;

class NewWarehouseFormRequest extends BaseFormRequest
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
            'g_branch_id' => 'required',
            'code' => 'required',
            'name' => 'required',
            'address' => 'required',
            'description' => 'nullable',
            'created_by' => 'nullable',
        ];
    }
}
