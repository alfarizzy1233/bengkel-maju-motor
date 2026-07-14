@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('pelanggan.index') }}">Data Pelanggan</a>
</li>

<li class="breadcrumb-item active">
    Tambah Pelanggan
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                <i class="bi bi-person-plus-fill"></i>

                Tambah Data Pelanggan

            </h4>

        </div>

        <div class="card-body">

            <form
                action="{{ route('pelanggan.store') }}"
                method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">

                        Nama Pelanggan

                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control @error('nama') is-invalid @enderror"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama pelanggan">

                    @error('nama')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Alamat

                    </label>

                    <textarea
                        name="alamat"
                        rows="4"
                        class="form-control @error('alamat') is-invalid @enderror"
                        placeholder="Masukkan alamat pelanggan">{{ old('alamat') }}</textarea>

                    @error('alamat')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <div class="mb-4">

                    <label class="form-label">

                        Nomor HP

                    </label>

                    <input
                        type="text"
                        name="telepon"
                        class="form-control @error('telepon') is-invalid @enderror"
                        value="{{ old('telepon') }}"
                        placeholder="Contoh: 081234567890">

                    @error('telepon')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>
                <div class="mb-4">

                    <label class="form-label">

                        Email

                    </label>

                    <input
                        type="text"
                        name="Email"
                        class="form-control @error('Email') is-invalid @enderror"
                        value="{{ old('Email') }}"
                        placeholder="Contoh: pelanggan@email.com">

                    @error('Email')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                    @enderror

                </div>

                <div class="d-flex justify-content-between">

                    <a
                        href="{{ route('pelanggan.index') }}"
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