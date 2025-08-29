<?php

namespace App\Http\Requests\General\Setting\User;

use App\Http\Requests\BaseFormRequest;

class NewUserFormRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'email' => 'required|email|unique:g_users,email',
            'password' => 'required|regex:/^(?=.*\d)(?=.*[!@#$%^&*_-])(?=.*[a-z])(?=.*[A-Z]).{8,}$/',
            'confirm_password' => 'required|same:password',
            'g_role_id' => 'required',
            'g_employee_id' => 'required|unique:g_users,id',
            'g_company_id' => 'required',
            'g_branch_id' => 'required',
            'g_holding_id' => 'required'
        ];
    }
}
