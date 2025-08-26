<?php

namespace App\Http\Requests\General\Setting\Role;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class NewRoleFormRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'g_company_id' => 'required',
            'code' => 'nullable',
            'name' => ['required', Rule::unique('g_roles')->where(function($query){
                $query->where('g_company_id', auth()->user()->g_company_id);
            })],
            'description' => 'required',
            'permissions.*' => 'nullable'
        ];
    }
}
