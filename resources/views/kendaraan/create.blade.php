@extends('layouts.app')

@section('title', 'Tambah Kendaraan')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('kendaraan.index') }}">Data Kendaraan</a>
</li>

<li class="breadcrumb-item active">
    Tambah Kendaraan
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                <i class="bi bi-plus-circle-fill"></i>

                Tambah Data Kendaraan

            </h4>

        </div>

        <div class="card-body">

            <form
                action="{{ route('kendaraan.store') }}"
                method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Pemilik Kendaraan

                        </label>

                        <select
                            name="pelanggan_id"
                            class="form-select @error('pelanggan_id') is-invalid @enderror">

                            <option value="">

                                -- Pilih Pelanggan --

                            </option>

                            @foreach($pelanggans as $pelanggan)

                                <option
                                    value="{{ $pelanggan->id }}"
                                    {{ old('pelanggan_id') == $pelanggan->id ? 'selected' : '' }}>

                                    {{ $pelanggan->nama }}

                                </option>

                            @endforeach

                        </select>

                        @error('pelanggan_id')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Merk Kendaraan

                        </label>

                        <input
                            type="text"
                            name="merk"
                            class="form-control @error('merk') is-invalid @enderror"
                            value="{{ old('merk') }}"
                            placeholder="Contoh: Honda">

                        @error('merk')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Tipe Kendaraan

                        </label>

                        <input
                            type="text"
                            name="tipe"
                            class="form-control @error('tipe') is-invalid @enderror"
                            value="{{ old('tipe') }}"
                            placeholder="Contoh: Beat CBS">

                        @error('tipe')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Tahun

                        </label>

                        <input
                            type="number"
                            name="tahun"
                            class="form-control @error('tahun') is-invalid @enderror"
                            value="{{ old('tahun') }}"
                            placeholder="Contoh: 2024">

                        @error('tahun')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Plat Nomor

                        </label>

                        <input
                            type="text"
                            name="nomor_polisi"
                            class="form-control @error('nomor_polisi') is-invalid @enderror"
                            value="{{ old('nomor_polisi') }}"
                            placeholder="Contoh: BM 1234 XX">

                        @error('nomor_polisi')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Warna

                        </label>

                        <input
                            type="text"
                            name="warna"
                            class="form-control @error('warna') is-invalid @enderror"
                            value="{{ old('warna') }}"
                            placeholder="Contoh: Hitam">

                        @error('warna')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

                <div class="d-flex justify-content-between">

                    <a
                        href="{{ route('kendaraan.index') }}"
                        class="btn btn-secondary">

                        <i class="bi bi-arrow-left"></i>

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="bi bi-save-fill"></i>

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection