@extends('layouts.app')

@section('title', 'Edit Kendaraan')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('kendaraan.index') }}">Data Kendaraan</a>
</li>

<li class="breadcrumb-item active">
    Edit Kendaraan
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-warning">

            <h4 class="mb-0">

                <i class="bi bi-pencil-square"></i>

                Edit Data Kendaraan

            </h4>

        </div>

        <div class="card-body">

            <form
                action="{{ route('kendaraan.update', $kendaraan) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Pemilik Kendaraan

                        </label>

                        <select
                            name="pelanggan_id"
                            class="form-select @error('pelanggan_id') is-invalid @enderror">

                            @foreach($pelanggans as $pelanggan)

                                <option
                                    value="{{ $pelanggan->id }}"
                                    {{ old('pelanggan_id', $kendaraan->pelanggan_id) == $pelanggan->id ? 'selected' : '' }}>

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
                            value="{{ old('merk', $kendaraan->merk) }}">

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
                            value="{{ old('tipe', $kendaraan->tipe) }}">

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

                        <select
                            name="tahun"
                            class="form-select @error('tahun') is-invalid @enderror">

                            @for($tahun = date('Y'); $tahun >= 1980; $tahun--)

                                <option
                                    value="{{ $tahun }}"
                                    {{ old('tahun', $kendaraan->tahun) == $tahun ? 'selected' : '' }}>

                                    {{ $tahun }}

                                </option>

                            @endfor

                        </select>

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
                            value="{{ old('nomor_polisi', $kendaraan->nomor_polisi) }}">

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
                            value="{{ old('warna', $kendaraan->warna) }}">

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
                        class="btn btn-warning">

                        <i class="bi bi-check-circle-fill"></i>

                        Simpan Perubahan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection