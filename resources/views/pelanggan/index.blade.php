@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item active">
    Data Pelanggan
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <h4 class="mb-0">

                        <i class="bi bi-people-fill"></i>

                        Data Pelanggan

                    </h4>

                </div>

                <div class="col-md-6 text-md-end">

                    <a
                        href="{{ route('pelanggan.create') }}"
                        class="btn btn-primary">

                        <i class="bi bi-plus-circle"></i>

                        Tambah Pelanggan

                    </a>

                </div>

            </div>

        </div>

        <div class="card-body">

            <form
                method="GET"
                action="{{ route('pelanggan.index') }}"
                class="row mb-4">

                <div class="col-md-4">

                    <div class="input-group">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari pelanggan..."
                            value="{{ $search }}">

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

                            <th width="70">
                                No
                            </th>

                            <th>
                                Nama
                            </th>

                            <th>
                                Alamat
                            </th>

                            <th width="170">
                                Nomor HP
                            </th>

                            <th width="170">
                                Email
                            </th>

                            <th width="220">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pelanggans as $pelanggan)

                        <tr>

                            <td>

                                {{ $loop->iteration + ($pelanggans->firstItem() - 1) }}

                            </td>

                            <td>

                                {{ $pelanggan->nama }}

                            </td>

                            <td>

                                {{ $pelanggan->alamat }}

                            </td>

                            <td>

                                {{ $pelanggan->telepon }}

                            </td>

                            <td>

                                {{ $pelanggan->email }}

                            </td>

                            <td>

                                <a
                                    href="{{ route('pelanggan.show',$pelanggan) }}"
                                    class="btn btn-info btn-sm text-white">

                                    <i class="bi bi-eye-fill"></i>

                                </a>

                                <a
                                    href="{{ route('pelanggan.edit',$pelanggan) }}"
                                    class="btn btn-warning btn-sm text-white">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form
                                    action="{{ route('pelanggan.destroy',$pelanggan) }}"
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

                            <td
                                colspan="5"
                                class="text-center py-5">

                                <i class="bi bi-inbox display-5"></i>

                                <br><br>

                                Belum ada data pelanggan.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $pelanggans->links() }}

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')

<script>

document.querySelectorAll('.form-delete').forEach(form => {

    form.addEventListener('submit', function(e){

        e.preventDefault();

        Swal.fire({

            title: 'Hapus Data?',

            text: 'Data pelanggan akan dihapus.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal'

        }).then((result)=>{

            if(result.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>

@endpush