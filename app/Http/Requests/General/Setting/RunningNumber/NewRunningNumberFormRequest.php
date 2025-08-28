<?php

namespace App\Http\Requests\General\Setting\RunningNumber;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class NewRunningNumberFormRequest extends BaseFormRequest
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
            'g_module_id' => ['required', Rule::unique('g_running_numbers')->where(function($query){
                $query->where('g_company_id', auth()->user()->g_company_id)->whereNull('deleted_at');
            })],
            'format_number' => 'required',
            'created_by' => 'required'
        ];
    }

    public function defaults() {
        return array_merge(parent::defaults(), [
            'created_by' => auth()->user()->id
        ]);
    }
}
