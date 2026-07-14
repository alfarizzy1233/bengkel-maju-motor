<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PelangganRequest extends FormRequest
{
    /**
     * Menentukan apakah user diizinkan melakukan request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi.
     */
    public function rules(): array
    {
        return [

            'nama' => [
                'required',
                'max:100'
            ],

            'alamat' => [
                'required'
            ],

            'telepon' => [
                'required',
                'max:20'
            ],

            'email' => [
                'nullable',
                'email'
            ],

        ];
    }

    /**
     * Pesan validasi.
     */
    public function messages(): array
    {
        return [

            'nama.required' => 'Nama pelanggan wajib diisi.',
            'nama.max' => 'Nama pelanggan maksimal 100 karakter.',

            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',

            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',

        ];
    }

    /**
     * Nama atribut.
     */
    public function attributes(): array
    {
        return [

            'nama' => 'Nama',

            'alamat' => 'Alamat',

            'no_hp' => 'Nomor HP',

        ];
    }
}