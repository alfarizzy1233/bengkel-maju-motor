<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SparepartRequest extends FormRequest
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

            'kode' => [
                'required',
                'string',
                'max:30',
                'unique:spareparts,kode,' . $this->sparepart?->id,
            ],

            'nama' => [
                'required',
                'string',
                'max:100',
            ],

            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],
            
            'satuan' => [
                'required',
                'string',
                'max:30',
            ],

            'stok' => [
                'required',
                'integer',
                'min:0',
            ],

        ];
    }

    /**
     * Pesan validasi.
     */
    public function messages(): array
    {
        return [

            'kode.required' => 'Kode sparepart wajib diisi.',
            'kode.unique' => 'Kode sparepart sudah digunakan.',
            'kode.max' => 'Kode sparepart maksimal 30 karakter.',

            'nama.required' => 'Nama sparepart wajib diisi.',
            'nama.max' => 'Nama sparepart maksimal 100 karakter.',

            'harga.required' => 'Harga wajib diisi.',
            'harga.numeric' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',

            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',

        ];
    }

    /**
     * Nama atribut.
     */
    public function attributes(): array
    {
        return [

            'kode' => 'Kode Sparepart',

            'nama' => 'Nama Sparepart',

            'harga' => 'Harga',

            'stok' => 'Stok',

            'satuan' => 'satuan',

        ];
    }
}