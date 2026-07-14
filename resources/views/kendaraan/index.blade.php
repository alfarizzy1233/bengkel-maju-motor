@extends('layouts.app')

@section('title', 'Data Kendaraan')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item active">
    Data Kendaraan
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <h4 class="mb-0">

                        <i class="bi bi-truck"></i>

                        Data Kendaraan

                    </h4>

                </div>

                <div class="col-md-6 text-end">

                    <a
                        href="{{ route('kendaraan.create') }}"
                        class="btn btn-primary">

                        <i class="bi bi-plus-circle"></i>

                        Tambah Kendaraan

                    </a>

                </div>

            </div>

        </div>

        <div class="card-body">

            <form
                action="{{ route('kendaraan.index') }}"
                method="GET"
                class="row mb-4">

                <div class="col-md-4">

                    <div class="input-group">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ $search }}"
                            placeholder="Cari kendaraan...">

                        <button
                            class="btn btn-primary"
                            type="submit">

                            <i class="bi bi-search"></i>

                        </button>

                    </div>

                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-primary">

                        <tr>

                            <th width="60">

                                No

                            </th>

                            <th>

                                Pemilik

                            </th>

                            <th>

                                Merk

                            </th>

                            <th>

                                Tipe

                            </th>

                            <th>

                                Tahun

                            </th>

                            <th>

                                Plat Nomor

                            </th>

                            <th>

                                Warna

                            </th>

                            <th width="220">

                                Aksi

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($kendaraans as $kendaraan)

                        <tr>

                            <td>

                                {{ $loop->iteration + ($kendaraans->firstItem() - 1) }}

                            </td>

                            <td>

                                {{ $kendaraan->pelanggan->nama }}

                            </td>

                            <td>

                                {{ $kendaraan->merk }}

                            </td>

                            <td>

                                {{ $kendaraan->tipe }}

                            </td>

                            <td>

                                {{ $kendaraan->tahun }}

                            </td>

                            <td>

                                <span class="badge bg-success">

                                    {{ $kendaraan->nomor_polisi }}

                                </span>

                            </td>

                            <td>

                                {{ $kendaraan->warna }}

                            </td>

                            <td>

                                <a
                                    href="{{ route('kendaraan.show', $kendaraan) }}"
                                    class="btn btn-info btn-sm text-white">

                                    <i class="bi bi-eye-fill"></i>

                                </a>

                                <a
                                    href="{{ route('kendaraan.edit', $kendaraan) }}"
                                    class="btn btn-warning btn-sm text-white">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form
                                    action="{{ route('kendaraan.destroy', $kendaraan) }}"
                                    method="POST"
                                    class="d-inline form-delete">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm">

                                        <i class="bi bi-trash-fill"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="8" class="text-center py-5">

                                <i class="bi bi-truck display-4"></i>

                                <br><br>

                                Belum ada data kendaraan.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $kendaraans->links() }}

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>

document.querySelectorAll('.form-delete').forEach(function(form){

    form.addEventListener('submit', function(e){

        e.preventDefault();

        Swal.fire({

            title:'Hapus Data?',

            text:'Data kendaraan akan dihapus.',

            icon:'warning',

            showCancelButton:true,

            confirmButtonText:'Ya',

            cancelButtonText:'Batal',

            confirmButtonColor:'#dc3545'

        }).then((result)=>{

            if(result.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>

@endpush