@extends('layouts.app')

@section('title', 'Tambah Mekanik')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('mekanik.index') }}">Data Mekanik</a>
</li>

<li class="breadcrumb-item active">
    Tambah Mekanik
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                <i class="bi bi-person-plus-fill"></i>

                Tambah Data Mekanik

            </h4>

        </div>

        <div class="card-body">

            <form
                action="{{ route('mekanik.store') }}"
                method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Nama Mekanik

                        </label>

                        <input
                            type="text"
                            name="nama"
                            class="form-control @error('nama') is-invalid @enderror"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama mekanik">

                        @error('nama')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Keahlian

                        </label>

                        <input
                            type="text"
                            name="keahlian"
                            class="form-control @error('keahlian') is-invalid @enderror"
                            value="{{ old('keahlian') }}"
                            placeholder="Contoh: Servis Mesin">

                        @error('keahlian')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Nomor HP

                        </label>

                        <input
                            type="text"
                            name="telepon"
                            class="form-control @error('telepon') is-invalid @enderror"
                            value="{{ old('telepon') }}"
                            placeholder="08xxxxxxxxxx">

                        @error('telepon')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Alamat

                        </label>

                        <textarea
                            name="alamat"
                            rows="3"
                            class="form-control @error('alamat') is-invalid @enderror"
                            placeholder="Masukkan alamat mekanik">{{ old('alamat') }}</textarea>

                        @error('alamat')

                            <div class="invalid-feedback">

                                {{ $message }}

                            </div>

                        @enderror

                    </div>

                </div>

                <div class="d-flex justify-content-between">

                    <a
                        href="{{ route('mekanik.index') }}"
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