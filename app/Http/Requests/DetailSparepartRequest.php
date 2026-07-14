<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DetailSparepartRequest extends FormRequest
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

            'sparepart_id' => [
                'required',
                'exists:spareparts,id',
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

            'sparepart_id.required' => 'Sparepart wajib dipilih.',

            'sparepart_id.exists' => 'Sparepart tidak ditemukan.',

            'qty.required' => 'Jumlah wajib diisi.',

            'qty.integer' => 'Jumlah harus berupa angka.',

            'qty.min' => 'Jumlah minimal 1.',

        ];
    }

    /**
     * Custom Attribute.
     */
    public function attributes(): array
    {
        return [

            'sparepart_id' => 'Sparepart',

            'qty' => 'Jumlah',

        ];
    }
}