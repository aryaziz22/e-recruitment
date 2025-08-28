<?php

namespace App\Http\Requests\MM\Setting\ItemType;

use App\Http\Requests\BaseFormRequest;

class UpdateItemTypeFormRequest extends BaseFormRequest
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
            'description' => 'nullable',
            'product_type' => 'nullable',
            'type' => 'required',
        ];
    }
}
