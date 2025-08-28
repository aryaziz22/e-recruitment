<?php

namespace App\Http\Requests\General\Setting\Profile;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Foundation\Http\FormRequest;

class CreateUpdateProfile extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id'        => 'nullable',
            'nama_depan'        => 'required',
            'nama_belakang'     => 'required',
            'negara'          => 'required',
            'provinsi'          => 'required',
            'kota'              => 'required',
            'alamat'            => 'nullable',
            'kota_domisili'     => 'required',
            'alamat_domisili'   => 'nullable',
            'tanggal_lahir'     => 'nullable|date',
            'jenis_kelamin'     => 'required',
            'email'             => 'required|email',
            'no_ktp'            => 'required',
            'no_hp'             => 'required',
            'g_users_id'        => 'required',
            'link_gambar'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg, bmp|max:2048',
        ];
    }

}
