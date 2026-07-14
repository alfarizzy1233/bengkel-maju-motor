<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MekanikRequest extends FormRequest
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
                'string',
                'max:100',
            ],

            'keahlian' => [
                'required',
                'string',
                'max:100',
            ],

            'telepon' => [
                'required',
                'string',
                'max:20',
                'unique:mekaniks,telepon,' . $this->mekanik?->id,
            ],

            'alamat' => [
                'required',
                'string',
                'max:255',
            ],

        ];
    }

    /**
     * Pesan validasi.
     */
    public function messages(): array
    {
        return [

            'nama.required' => 'Nama mekanik wajib diisi.',
            'nama.max' => 'Nama mekanik maksimal 100 karakter.',

            'keahlian.required' => 'Keahlian wajib diisi.',
            'keahlian.max' => 'Keahlian maksimal 100 karakter.',

            'telepon.required' => 'Nomor HP wajib diisi.',
            'telepon.unique' => 'Nomor HP sudah digunakan.',
            'telepon.max' => 'Nomor HP maksimal 20 karakter.',

            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.max' => 'Alamat maksimal 255 karakter.',

        ];
    }

    /**
     * Nama atribut.
     */
    public function attributes(): array
    {
        return [

            'nama' => 'Nama Mekanik',

            'keahlian' => 'Keahlian',

            'telepon' => 'Nomor HP',

            'alamat' => 'Alamat',

        ];
    }
}