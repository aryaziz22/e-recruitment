<?php

namespace App\Http\Requests;

use App\Http\Traits\RequestDefaultValuesTrait;
use Illuminate\Foundation\Http\FormRequest;

class BaseFormRequest extends FormRequest
{
    use RequestDefaultValuesTrait;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) !is_null($this->user());
    }

    protected function defaults()
    {
        return [
            'g_users_id' => auth()->user()->id,
        ];
    }
}
