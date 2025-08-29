<?php

namespace App\Http\Requests;


class ApprovalFormRequest extends BaseFormRequest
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
            'note' => 'nullable',
            'date_void' => 'nullable'
        ];
    }
}
