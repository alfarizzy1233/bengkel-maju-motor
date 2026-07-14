@extends('layouts.app')

@section('title', 'Laporan Transaksi Servis')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">

            <h4 class="mb-0">

                <i class="bi bi-file-earmark-bar-graph"></i>

                Laporan Transaksi Servis

            </h4>

        </div>

        <div class="card-body">

            <form
                method="GET"
                action="{{ route('laporan.index') }}"
                class="row g-3 mb-4">

                <div class="col-md-3">

                    <label class="form-label">

                        Tanggal Awal

                    </label>

                    <input
                        type="date"
                        name="tanggal_awal"
                        value="{{ request('tanggal_awal') }}"
                        class="form-control">

                </div>

                <div class="col-md-3">

                    <label class="form-label">

                        Tanggal Akhir

                    </label>

                    <input
                        type="date"
                        name="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}"
                        class="form-control">

                </div>

                <div class="col-md-3">

                    <label class="form-label">

                        Status

                    </label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="">

                            Semua Status

                        </option>

                        <option
                            value="Menunggu"
                            @selected(request('status')=='Menunggu')>

                            Menunggu

                        </option>

                        <option
                            value="Diproses"
                            @selected(request('status')=='Diproses')>

                            Diproses

                        </option>

                        <option
                            value="Selesai"
                            @selected(request('status')=='Selesai')>

                            Selesai

                        </option>

                        <option
                            value="Dibayar"
                            @selected(request('status')=='Dibayar')>

                            Dibayar

                        </option>

                    </select>

                </div>

                <div class="col-md-3 d-flex align-items-end">

                    <button
                        class="btn btn-primary me-2">

                        <i class="bi bi-search"></i>

                        Filter

                    </button>

                    <a
                        href="{{ route('laporan.index') }}"
                        class="btn btn-secondary">

                        Reset

                    </a>
                    <a
                        href="{{ route('laporan.pdf', request()->query()) }}"
                        class="btn btn-danger">

                        <i class="bi bi-file-earmark-pdf"></i>

                        Export PDF

                    </a>

                </div>

            </form>

            <div class="alert alert-success">

                <strong>Total Pendapatan :</strong>

                Rp {{ number_format($totalPendapatan,0,',','.') }}

            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>

                            <th>Kode Servis</th>

                            <th>Tanggal</th>

                            <th>Pelanggan</th>

                            <th>Kendaraan</th>

                            <th>Mekanik</th>

                            <th>Status</th>

                            <th>Total</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($laporan as $item)

                        <tr>

                            <td>

                                {{ $loop->iteration + ($laporan->firstItem() - 1) }}

                            </td>

                            <td>

                                {{ $item->kode_servis }}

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

                                @switch($item->status)

                                    @case('Menunggu')

                                        <span class="badge bg-secondary">

                                            Menunggu

                                        </span>

                                    @break

                                    @case('Diproses')

                                        <span class="badge bg-warning text-dark">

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

                                Rp {{ number_format($item->grand_total,0,',','.') }}

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td
                                colspan="8"
                                class="text-center">

                                Tidak ada data.

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                {{ $laporan->links() }}

            </div>

        </div>

    </div>

</div>

@endsection