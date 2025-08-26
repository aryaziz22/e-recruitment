<?php

namespace App\Http\Requests\General\Setting\User;

use App\Http\Requests\BaseFormRequest;

class UpdateUserFormRequest extends BaseFormRequest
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
            'name' => 'required',
            'email' => 'required|email|unique:g_users,email,'.$this->id,
            'g_employee_id' => 'required|unique:g_users,id,'.$this->id,
            'g_role_id' => 'required',
            'g_company_id' => 'required',
            'g_branch_id' => 'required',
            'g_holding_id' => 'required'
        ];
    }
}
