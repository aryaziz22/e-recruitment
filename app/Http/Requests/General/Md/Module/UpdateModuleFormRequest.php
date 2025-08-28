<?php

namespace App\Http\Requests\General\Md\Module;

use App\Http\Requests\BaseFormRequest;

class UpdateModuleFormRequest extends BaseFormRequest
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
            'name' => 'required|unique:g_modules,name,' . $this->id,
            'table_name' => 'required',
            'description' => 'nullable',
            'category' => 'nullable',
            'module_category' => 'nullable',
            'moduleLine.*.id' => 'nullable',
            'moduleLine.*.g_module_id' => 'nullable',
            'moduleLine.*.name' => 'required',
            'moduleLine.*.table_name' => 'required',
            'moduleLine.*.column_name' => 'required',
            'moduleLine.*.column_reference' => 'required',
            'moduleLine.*.column_value' => 'required',
            'deleteLine' => 'nullable',
        ];
    }
}
