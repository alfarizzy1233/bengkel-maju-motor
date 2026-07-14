@extends('layouts.app')

@section('title', 'Tambah Transaksi Servis')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('servis.index') }}">Transaksi Servis</a>
</li>

<li class="breadcrumb-item active">
    Tambah Servis
</li>

@endsection

@section('content')

<div class="container-fluid">

    <form
        action="{{ route('servis.store') }}"
        method="POST">

        @csrf

        <div class="card shadow-sm border-0">

            <div class="card-header bg-success text-white">

                <h4 class="mb-0">

                    <i class="bi bi-tools"></i>

                    Form Pendaftaran Servis

                </h4>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Pelanggan

                        </label>

                        <select
                            name="pelanggan_id"
                            class="form-select @error('pelanggan_id') is-invalid @enderror">

                            <option value="">-- Pilih Pelanggan --</option>

                            @foreach($pelanggans as $pelanggan)

                                <option
                                    value="{{ $pelanggan->id }}"
                                    @selected(old('pelanggan_id') == $pelanggan->id)>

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

                            Kendaraan

                        </label>

                        <select
                            name="kendaraan_id"
                            class="form-select @error('kendaraan_id') is-invalid @enderror">

                            <option value="">-- Pilih Kendaraan --</option>

                            @foreach($kendaraans as $kendaraan)

                                <option
                                    value="{{ $kendaraan->id }}"
                                    @selected(old('kendaraan_id') == $kendaraan->id)>

                                    {{ $kendaraan->identitas }}

                                </option>

                            @endforeach

                        </select>

                        @error('kendaraan_id')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Mekanik

                        </label>

                        <select
                            name="mekanik_id"
                            class="form-select @error('mekanik_id') is-invalid @enderror">

                            <option value="">-- Pilih Mekanik --</option>

                            @foreach($mekaniks as $mekanik)

                                <option
                                    value="{{ $mekanik->id }}"
                                    @selected(old('mekanik_id') == $mekanik->id)>

                                    {{ $mekanik->nama_lengkap }}

                                </option>

                            @endforeach

                        </select>

                        @error('mekanik_id')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Tanggal Servis

                        </label>

                        <input
                            type="date"
                            name="tanggal_servis"
                            value="{{ old('tanggal_servis', date('Y-m-d')) }}"
                            class="form-control @error('tanggal_servis') is-invalid @enderror">

                        @error('tanggal_servis')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Keluhan Pelanggan

                    </label>

                    <textarea
                        name="keluhan"
                        rows="4"
                        class="form-control @error('keluhan') is-invalid @enderror">{{ old('keluhan') }}</textarea>

                    @error('keluhan')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Diagnosa Awal

                    </label>

                    <textarea
                        name="diagnosa"
                        rows="4"
                        class="form-control">{{ old('diagnosa') }}</textarea>

                </div>

            </div>

            <div class="card-footer d-flex justify-content-between">

                <a
                    href="{{ route('servis.index') }}"
                    class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

                <button
                    class="btn btn-success">

                    <i class="bi bi-save"></i>

                    Simpan Transaksi

                </button>

            </div>

        </div>

    </form>

</div>

@endsection