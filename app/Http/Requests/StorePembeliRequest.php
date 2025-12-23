<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePembeliRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'KTP' => 'required|string|unique:pembeli,KTP|max:20',
            'Nama_pembeli' => 'required|string|max:255',
            'Alamat_pembeli' => 'required|string',
            'Telp_pembeli' => 'required|string|max:20',
        ];
    }

    public function messages()
    {
        return [
            'KTP.required' => 'KTP harus diisi',
            'KTP.unique' => 'KTP sudah terdaftar',
            'Nama_pembeli.required' => 'Nama pembeli harus diisi',
            'Alamat_pembeli.required' => 'Alamat harus diisi',
            'Telp_pembeli.required' => 'Telepon harus diisi',
        ];
    }
}
