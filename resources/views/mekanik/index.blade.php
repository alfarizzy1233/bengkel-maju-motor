@extends('layouts.app')

@section('title', 'Data Mekanik')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item active">
    Data Mekanik
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <h4 class="mb-0">

                        <i class="bi bi-person-workspace"></i>

                        Data Mekanik

                    </h4>

                </div>

                <div class="col-md-6 text-end">

                    <a
                        href="{{ route('mekanik.create') }}"
                        class="btn btn-primary">

                        <i class="bi bi-plus-circle"></i>

                        Tambah Mekanik

                    </a>

                </div>

            </div>

        </div>

        <div class="card-body">

            <form
                action="{{ route('mekanik.index') }}"
                method="GET"
                class="row mb-4">

                <div class="col-md-4">

                    <div class="input-group">

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ $search }}"
                            placeholder="Cari mekanik...">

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

                            <th width="60">No</th>

                            <th>Nama Mekanik</th>

                            <th>Keahlian</th>

                            <th>No. HP</th>

                            <th>Alamat</th>

                            <th width="220">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($mekaniks as $mekanik)

                        <tr>

                            <td>

                                {{ $loop->iteration + ($mekaniks->firstItem() - 1) }}

                            </td>

                            <td>

                                <strong>{{ $mekanik->nama }}</strong>

                            </td>

                            <td>

                                <span class="badge bg-success">

                                    {{ $mekanik->keahlian }}

                                </span>

                            </td>

                            <td>

                                {{ $mekanik->telepon }}

                            </td>

                            <td>

                                {{ $mekanik->alamat }}

                            </td>

                            <td>

                                <a
                                    href="{{ route('mekanik.show', $mekanik) }}"
                                    class="btn btn-info btn-sm text-white">

                                    <i class="bi bi-eye-fill"></i>

                                </a>

                                <a
                                    href="{{ route('mekanik.edit', $mekanik) }}"
                                    class="btn btn-warning btn-sm text-white">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form
                                    action="{{ route('mekanik.destroy', $mekanik) }}"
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

                            <td colspan="6" class="text-center py-5">

                                <i class="bi bi-person-workspace display-4"></i>

                                <br><br>

                                Belum ada data mekanik.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $mekaniks->links() }}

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

            title: 'Hapus Data?',

            text: 'Data mekanik akan dihapus.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonText: 'Batal',

            confirmButtonText: 'Ya, Hapus'

        }).then((result)=>{

            if(result.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>

@endpush
