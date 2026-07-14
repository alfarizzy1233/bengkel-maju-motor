<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DetailServisRequest extends FormRequest
{
    /**
     * Determine if the user is authorized.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation Rules.
     */
    public function rules(): array
    {
        return [

            'nama_jasa' => [
                'required',
                'string',
                'max:100',
            ],

            'harga' => [
                'required',
                'numeric',
                'min:0',
            ],

            'qty' => [
                'required',
                'integer',
                'min:1',
            ],

        ];
    }

    /**
     * Validation Messages.
     */
    public function messages(): array
    {
        return [

            'nama_jasa.required' => 'Nama jasa wajib diisi.',

            'harga.required' => 'Harga jasa wajib diisi.',

            'harga.numeric' => 'Harga harus berupa angka.',

            'qty.required' => 'Jumlah wajib diisi.',

            'qty.integer' => 'Jumlah harus berupa angka.',

            'qty.min' => 'Jumlah minimal 1.',

        ];
    }

    /**
     * Custom Attribute Names.
     */
    public function attributes(): array
    {
        return [

            'nama_jasa' => 'Nama Jasa',

            'harga' => 'Harga',

            'qty' => 'Jumlah',

        ];
    }
}