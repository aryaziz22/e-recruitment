<?php

namespace App\Http\Requests\FA\MasterData\Period;

use App\Http\Requests\BaseFormRequest;

class UpdatePeriodFormRequest extends BaseFormRequest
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
            'is_holding' => 'nullable',
            'month' => 'required',
            'year' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ];
    }
}
