@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')

<li class="breadcrumb-item active">
    Dashboard
</li>

@endsection

@section('content')

<div class="container-fluid">

    {{-- Header Dashboard --}}

    <div class="row mb-4">

        <div class="col-lg-12">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <h3 class="fw-bold mb-2">

                        Selamat Datang,
                        {{ Auth::user()->name }}

                    </h3>

                    <p class="text-muted mb-0">

                        Selamat datang di Sistem Informasi Bengkel
                        <strong>Maju Motor</strong>.

                        Gunakan menu di sebelah kiri untuk mengelola data
                        pelanggan, kendaraan, mekanik, sparepart,
                        transaksi servis, dan laporan.

                    </p>

                </div>

            </div>

        </div>

    </div>

    {{-- Statistik --}}

    <div class="row g-4 mt-4">

        <div class="row mb-4">

            <div class="col-md-3">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <h6>Total Pelanggan</h6>

                        <h2>{{ $totalPelanggan }}</h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <h6>Total Kendaraan</h6>

                        <h2>{{ $totalKendaraan }}</h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <h6>Total Mekanik</h6>

                        <h2>{{ $totalMekanik }}</h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <h6>Total Sparepart</h6>

                        <h2>{{ $totalSparepart }}</h2>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-4">

        <div class="col-lg-6">

            <div class="card shadow-sm">

                <div class="card-header">

                    Grafik Servis Bulanan

                </div>

                <div class="card-body">

                    <canvas id="servisChart"></canvas>

                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="card shadow-sm">

                <div class="card-header">

                    Grafik Pendapatan Bulanan

                </div>

                <div class="card-body">

                    <canvas id="pendapatanChart"></canvas>

                </div>

            </div>

        </div>

    </div>

    <div class="row mt-4">

        <div class="col-lg-12">

            <div class="card shadow-sm">

                <div class="card-header bg-danger text-white">

                    <i class="bi bi-exclamation-triangle-fill"></i>

                    Monitoring Stok Sparepart

                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">

                                <tr>

                                    <th width="70">No</th>
                                    <th>Kode</th>
                                    <th>Nama Sparepart</th>
                                    <th width="120">Stok</th>
                                    <th width="150">Status</th>

                                </tr>

                            </thead>

                            <tbody>

                            @forelse($stokMenipis as $item)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>{{ $item->kode }}</td>

                                    <td>{{ $item->nama }}</td>

                                    <td>{{ $item->stok }}</td>

                                    <td>

                                        @if($item->stok == 0)

                                            <span class="badge bg-dark">

                                                Habis

                                            </span>

                                        @elseif($item->stok <=5)

                                            <span class="badge bg-danger">

                                                Kritis

                                            </span>

                                        @else

                                            <span class="badge bg-warning text-dark">

                                                Menipis

                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5" class="text-center">

                                        Semua stok sparepart dalam kondisi aman.

                                    </td>

                                </tr>

                            @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- Ringkasan Servis --}}

    <div class="row mt-4">

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        Ringkasan Transaksi Servis

                    </h5>

                </div>

                <div class="row">

                    <div class="col-md-3">

                        <div class="card bg-primary text-white shadow-sm">

                            <div class="card-body">

                                <h6>Total Servis</h6>

                                <h2>{{ $totalServis }}</h2>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="card bg-warning shadow-sm">

                            <div class="card-body">

                                <h6>Menunggu</h6>

                                <h2>{{ $servisMenunggu }}</h2>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="card bg-success text-white shadow-sm">

                            <div class="card-body">

                                <h6>Dibayar</h6>

                                <h2>{{ $servisDibayar }}</h2>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="card bg-dark text-white shadow-sm">

                            <div class="card-body">

                                <h6>Pendapatan</h6>

                                <h4>

                                    Rp {{ number_format($pendapatan,0,',','.') }}

                                </h4>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h5 class="mb-0">

                        Quick Action

                    </h5>

                </div>

                <div class="card-body d-grid gap-2">

                    <a
                        href="{{ route('pelanggan.create') }}"
                        class="btn btn-primary">

                        <i class="bi bi-person-plus-fill"></i>

                        Tambah Pelanggan

                    </a>

                    <button
                        class="btn btn-success"
                        disabled>

                        <i class="bi bi-tools"></i>

                        Tambah Servis

                        <span class="badge bg-light text-dark">

                            Soon

                        </span>

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>

        const bulan = @json($servisBulanan->pluck('bulan'));

        const totalServis = @json($servisBulanan->pluck('total'));

        const totalPendapatan = @json($pendapatanBulanan->pluck('total'));

        new Chart(document.getElementById('servisChart'),{

            type:'bar',

            data:{

                labels:bulan,

                datasets:[{

                    label:'Jumlah Servis',

                    data:totalServis

                }]

            }

        });

        new Chart(document.getElementById('pendapatanChart'),{

            type:'line',

            data:{

                labels:bulan,

                datasets:[{

                    label:'Pendapatan',

                    data:totalPendapatan

                }]

            }

        });

    </script>
@endsection