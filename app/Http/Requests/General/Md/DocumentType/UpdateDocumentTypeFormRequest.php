<?php

namespace App\Http\Requests\General\Md\DocumentType;

use App\Http\Requests\BaseFormRequest;

class UpdateDocumentTypeFormRequest extends BaseFormRequest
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
            'code' => 'nullable',
            'name' => 'required',
            'description' => 'nullable',
            'type' => 'required',
            'g_module_id' => 'required',
            'created_by' => 'required',
        ];
    }
}
