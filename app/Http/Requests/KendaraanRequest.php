<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KendaraanRequest extends FormRequest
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

            'pelanggan_id' => [
                'required',
                'exists:pelanggans,id',
            ],

            'merk' => [
                'required',
                'string',
                'max:100',
            ],

            'tipe' => [
                'required',
                'string',
                'max:100',
            ],

            'tahun' => [
                'required',
                'digits:4',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ],

            'nomor_polisi' => [
                'required',
                'string',
                'max:20',
                'unique:kendaraans,nomor_polisi,' . $this->kendaraan?->id,
            ],

            'warna' => [
                'required',
                'string',
                'max:50',
            ],

        ];
    }

    /**
     * Pesan validasi.
     */
    public function messages(): array
    {
        return [

            'pelanggan_id.required' => 'Pemilik kendaraan wajib dipilih.',
            'pelanggan_id.exists' => 'Pemilik kendaraan tidak ditemukan.',

            'merk.required' => 'Merk kendaraan wajib diisi.',
            'merk.max' => 'Merk kendaraan maksimal 100 karakter.',

            'tipe.required' => 'Tipe kendaraan wajib diisi.',
            'tipe.max' => 'Tipe kendaraan maksimal 100 karakter.',

            'tahun.required' => 'Tahun kendaraan wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.digits' => 'Tahun harus terdiri dari 4 digit.',
            'tahun.min' => 'Tahun kendaraan tidak valid.',
            'tahun.max' => 'Tahun kendaraan tidak boleh melebihi tahun sekarang.',

            'nomor_polisi.required' => 'Plat nomor wajib diisi.',
            'nomor_polisi.unique' => 'Plat nomor sudah digunakan.',
            'nomor_polisi.max' => 'Plat nomor maksimal 20 karakter.',

            'warna.required' => 'Warna kendaraan wajib diisi.',
            'warna.max' => 'Warna kendaraan maksimal 50 karakter.',

        ];
    }

    /**
     * Nama atribut.
     */
    public function attributes(): array
    {
        return [

            'pelanggan_id' => 'Pemilik',

            'merk' => 'Merk',

            'tipe' => 'Tipe',

            'tahun' => 'Tahun',

            'nomor_polisi' => 'Nomor Polisi',

            'warna' => 'Warna',

        ];
    }
}