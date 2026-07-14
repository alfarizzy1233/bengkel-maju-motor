<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PembayaranRequest extends FormRequest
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

            'metode_pembayaran' => [
                'required',
                'in:Tunai,Transfer,QRIS',
            ],

            'jumlah_bayar' => [
                'required',
                'numeric',
                'min:0',
            ],

        ];
    }

    /**
     * Validation Messages.
     */
    public function messages(): array
    {
        return [

            'metode_pembayaran.required' =>
                'Metode pembayaran wajib dipilih.',

            'metode_pembayaran.in' =>
                'Metode pembayaran tidak valid.',

            'jumlah_bayar.required' =>
                'Jumlah pembayaran wajib diisi.',

            'jumlah_bayar.numeric' =>
                'Jumlah pembayaran harus berupa angka.',

            'jumlah_bayar.min' =>
                'Jumlah pembayaran tidak boleh kurang dari nol.',

        ];
    }

    /**
     * Attribute Labels.
     */
    public function attributes(): array
    {
        return [

            'metode_pembayaran' => 'Metode Pembayaran',

            'jumlah_bayar' => 'Jumlah Pembayaran',

        ];
    }
}