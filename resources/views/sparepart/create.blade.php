@extends('layouts.app')

@section('title', 'Tambah Sparepart')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('sparepart.index') }}">Data Sparepart</a>
</li>

<li class="breadcrumb-item active">
    Tambah Sparepart
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                <i class="bi bi-plus-circle-fill"></i>

                Tambah Data Sparepart

            </h4>

        </div>

        <div class="card-body">

            <form
                action="{{ route('sparepart.store') }}"
                method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Kode Sparepart

                        </label>

                        <input
                            type="text"
                            name="kode"
                            value="{{ old('kode') }}"
                            class="form-control @error('kode') is-invalid @enderror"
                            placeholder="Contoh : SP001">

                        @error('kode')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Nama Sparepart

                        </label>

                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            class="form-control @error('nama') is-invalid @enderror"
                            placeholder="Contoh : Kampas Rem">

                        @error('nama')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Harga

                        </label>

                        <input
                            type="text"
                            id="harga"
                            class="form-control"
                            placeholder="Masukkan Harga">

                        <input
                            type="hidden"
                            id="harga_asli"
                            name="harga"
                            value="{{ old('harga') }}">

                        @error('harga')

                        <div class="text-danger small">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Satuan

                        </label>

                        <input
                            type="text"
                            name="satuan"
                            value="{{ old('satuan') }}"
                            class="form-control @error('satuan') is-invalid @enderror"
                            placeholder="Contoh : Botol">

                        @error('satuan')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">

                            Stok

                        </label>

                        <input
                            type="number"
                            min="0"
                            name="stok"
                            value="{{ old('stok') }}"
                            class="form-control @error('stok') is-invalid @enderror">

                        @error('stok')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                        @enderror

                    </div>

                </div>

                <div class="d-flex justify-content-between">

                    <a
                        href="{{ route('sparepart.index') }}"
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

@push('scripts')

<script>

const harga = document.getElementById('harga');
const hargaAsli = document.getElementById('harga_asli');

if(hargaAsli.value){

    harga.value = Number(hargaAsli.value)
        .toLocaleString('id-ID');

}

harga.addEventListener('input', function(){

    let angka = this.value.replace(/\D/g,'');

    hargaAsli.value = angka;

    this.value = Number(angka || 0)
        .toLocaleString('id-ID');

    if(angka === ''){

        this.value='';

    }

});

</script>

@endpush