@extends('layouts.app')

@section('title', 'Data Transaksi Servis')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item active">
    Transaksi Servis
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">

                <i class="bi bi-tools"></i>

                Data Transaksi Servis

            </h4>

            <a
                href="{{ route('servis.create') }}"
                class="btn btn-light">

                <i class="bi bi-plus-circle"></i>

                Tambah Servis

            </a>

        </div>

        <div class="card-body">

            <form
                action="{{ route('servis.index') }}"
                method="GET"
                class="row mb-4">

                <div class="col-md-4">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Cari Kode Servis / Pelanggan">

                </div>

                <div class="col-md-2">

                    <button class="btn btn-primary">

                        <i class="bi bi-search"></i>

                        Cari

                    </button>

                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>

                            <th>Kode</th>

                            <th>Tanggal</th>

                            <th>Pelanggan</th>

                            <th>Kendaraan</th>

                            <th>Mekanik</th>

                            <th>Total</th>

                            <th>Status</th>

                            <th width="220">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($servis as $item)

                        <tr>

                            <td>

                                {{ $loop->iteration + ($servis->firstItem() - 1) }}

                            </td>

                            <td>

                                <span class="badge bg-dark">

                                    {{ $item->kode_servis }}

                                </span>

                            </td>

                            <td>

                                {{ $item->tanggal_servis->format('d-m-Y') }}

                            </td>

                            <td>

                                {{ $item->pelanggan->nama }}

                            </td>

                            <td>

                                {{ $item->kendaraan->identitas }}

                            </td>

                            <td>

                                {{ $item->mekanik->nama }}

                            </td>

                            <td>

                                Rp {{ number_format($item->grand_total,0,',','.') }}

                            </td>

                            <td>

                                @switch($item->status)

                                    @case('Menunggu')

                                        <span class="badge bg-secondary">

                                            Menunggu

                                        </span>

                                    @break

                                    @case('Diproses')

                                        <span class="badge bg-warning">

                                            Diproses

                                        </span>

                                    @break

                                    @case('Selesai')

                                        <span class="badge bg-success">

                                            Selesai

                                        </span>

                                    @break

                                    @case('Dibayar')

                                        <span class="badge bg-primary">

                                            Dibayar

                                        </span>

                                    @break

                                @endswitch

                            </td>

                            <td>

                                <a
                                    href="{{ route('servis.transaction',$item) }}"
                                    class="btn btn-info btn-sm">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <a
                                    href="{{ route('servis.edit',$item) }}"
                                    class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form
                                    action="{{ route('servis.destroy',$item) }}"
                                    method="POST"
                                    class="d-inline form-delete">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger btn-sm">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="9" class="text-center">

                                Belum ada transaksi servis.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $servis->links() }}

            </div>

        </div>

    </div>

</div>

@endsection