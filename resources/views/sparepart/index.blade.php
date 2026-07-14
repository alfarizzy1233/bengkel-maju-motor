@extends('layouts.app')

@section('title', 'Data Sparepart')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item active">
    Data Sparepart
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <div class="row align-items-center">

                <div class="col-md-6">

                    <h4 class="mb-0">

                        <i class="bi bi-box-seam"></i>

                        Data Sparepart

                    </h4>

                </div>

                <div class="col-md-6 text-end">

                    <a
                        href="{{ route('sparepart.create') }}"
                        class="btn btn-primary">

                        <i class="bi bi-plus-circle"></i>

                        Tambah Sparepart

                    </a>

                </div>

            </div>

        </div>

        <div class="card-body">

            <form
                action="{{ route('sparepart.index') }}"
                method="GET"
                class="row mb-4">

                <div class="col-md-4">

                    <div class="input-group">

                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Cari sparepart...">

                        <button
                            class="btn btn-primary">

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

                            <th>Kode</th>

                            <th>Nama Sparepart</th>

                            <th>Harga</th>

                            <th>Satuan</th>

                            <th>Stok</th>

                            <th width="220">Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($spareparts as $sparepart)

                        <tr>

                            <td>

                                {{ $loop->iteration + ($spareparts->firstItem()-1) }}

                            </td>

                            <td>

                                <span class="badge bg-dark">

                                    {{ $sparepart->kode }}

                                </span>

                            </td>

                            <td>

                                {{ $sparepart->nama }}

                            </td>

                            <td>

                                Rp {{ number_format($sparepart->harga,0,',','.') }}

                            </td>
                            

                            <td>

                                {{ $sparepart->satuan }}

                            </td>

                            <td>

                                @if($sparepart->stok > 10)

                                    <span class="badge bg-success">

                                        {{ $sparepart->stok }} (Aman)

                                    </span>

                                @elseif($sparepart->stok >= 5)

                                    <span class="badge bg-warning text-dark">

                                        {{ $sparepart->stok }} (Menipis)

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        {{ $sparepart->stok }} (Kritis)

                                    </span>

                                @endif

                            </td>

                            <td>

                                <a
                                    href="{{ route('sparepart.show',$sparepart) }}"
                                    class="btn btn-info btn-sm text-white">

                                    <i class="bi bi-eye-fill"></i>

                                </a>

                                <a
                                    href="{{ route('sparepart.edit',$sparepart) }}"
                                    class="btn btn-warning btn-sm text-white">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form
                                    action="{{ route('sparepart.destroy',$sparepart) }}"
                                    method="POST"
                                    class="d-inline form-delete">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger btn-sm">

                                        <i class="bi bi-trash-fill"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6" class="text-center py-5">

                                <i class="bi bi-box-seam display-4"></i>

                                <br><br>

                                Belum ada data sparepart.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $spareparts->links() }}

            </div>

        </div>

    </div>

</div>

@endsection