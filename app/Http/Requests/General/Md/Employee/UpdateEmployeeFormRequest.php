<?php

namespace App\Http\Requests\General\Md\Employee;

use App\Http\Requests\BaseFormRequest;

class UpdateEmployeeFormRequest extends BaseFormRequest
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
            'full_name' => 'required',
            'email' => 'nullable',
            'phone' => 'nullable',
            'gender' => 'nullable',
            'place_of_birth' => 'nullable',
            'date_of_birth' => 'nullable',
            'photo' => 'nullable',
            'marital_status' => 'nullable',
            'nationality' => 'nullable',
            'ktp' => 'nullable',
            'file_ktp' => 'nullable',
            'domicile_address' => 'nullable',
            'domicile_country' => 'nullable',
            'domicile_province' => 'nullable',
            'domicile_city' => 'nullable',
            'domicile_kecamatan' => 'nullable',
            'domicile_postal_code' => 'nullable',
            'domicile_phone' => 'nullable',
            'current_address' => 'nullable',
            'current_country' => 'nullable',
            'current_province' => 'nullable',
            'current_city' => 'nullable',
            'current_kecamatan' => 'nullable',
            'current_postal_code' => 'nullable',
            'current_phone' => 'nullable',
            'npwp' => 'nullable',
            'file_npwp' => 'nullable',
        ];
    }
}
