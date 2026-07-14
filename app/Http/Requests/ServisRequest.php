<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServisRequest extends FormRequest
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

            'pelanggan_id' => [
                'required',
                'exists:pelanggans,id'
            ],

            'kendaraan_id' => [
                'required',
                'exists:kendaraans,id'
            ],

            'mekanik_id' => [
                'required',
                'exists:mekaniks,id'
            ],

            'tanggal_servis' => [
                'required',
                'date'
            ],

            'keluhan' => [
                'required',
                'string'
            ],

            'diagnosa' => [
                'nullable',
                'string'
            ],

        ];
    }

    /**
     * Validation Messages.
     */
    public function messages(): array
    {
        return [

            'pelanggan_id.required' => 'Pelanggan wajib dipilih.',

            'pelanggan_id.exists' => 'Pelanggan tidak ditemukan.',

            'kendaraan_id.required' => 'Kendaraan wajib dipilih.',

            'kendaraan_id.exists' => 'Kendaraan tidak ditemukan.',

            'mekanik_id.required' => 'Mekanik wajib dipilih.',

            'mekanik_id.exists' => 'Mekanik tidak ditemukan.',

            'tanggal_servis.required' => 'Tanggal servis wajib diisi.',

            'tanggal_servis.date' => 'Format tanggal tidak valid.',

            'keluhan.required' => 'Keluhan wajib diisi.',

        ];
    }

    /**
     * Custom Attribute Name.
     */
    public function attributes(): array
    {
        return [

            'pelanggan_id' => 'Pelanggan',

            'kendaraan_id' => 'Kendaraan',

            'mekanik_id' => 'Mekanik',

            'tanggal_servis' => 'Tanggal Servis',

            'keluhan' => 'Keluhan',

            'diagnosa' => 'Diagnosa',

        ];
    }
}