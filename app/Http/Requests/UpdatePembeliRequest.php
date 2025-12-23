<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePembeliRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'KTP' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pembeli', 'KTP')->ignore($this->route('pembeli')?->KTP, 'KTP'),
            ],
            'Nama_pembeli' => 'required|string|max:255',
            'Alamat_pembeli' => 'required|string',
            'Telp_pembeli' => 'required|string|max:20',
        ];
    }

    public function messages()
    {
        return [
            'Nama_pembeli.required' => 'Nama pembeli harus diisi',
            'Alamat_pembeli.required' => 'Alamat harus diisi',
            'Telp_pembeli.required' => 'Telepon harus diisi',
        ];
    }
}
