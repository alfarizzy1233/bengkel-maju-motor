@extends('layouts.app')

@section('title', 'Detail Kendaraan')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('kendaraan.index') }}">Data Kendaraan</a>
</li>

<li class="breadcrumb-item active">
    Detail Kendaraan
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-info text-white">

            <h4 class="mb-0">

                <i class="bi bi-truck"></i>

                Detail Data Kendaraan

            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="250">
                        ID Kendaraan
                    </th>

                    <td>

                        {{ $kendaraan->id }}

                    </td>

                </tr>

                <tr>

                    <th>
                        Pemilik Kendaraan
                    </th>

                    <td>

                        <span class="badge bg-primary fs-6">

                            {{ $kendaraan->pelanggan->nama }}

                        </span>

                    </td>

                </tr>

                <tr>

                    <th>
                        Merk
                    </th>

                    <td>

                        {{ $kendaraan->merk }}

                    </td>

                </tr>

                <tr>

                    <th>
                        Tipe
                    </th>

                    <td>

                        {{ $kendaraan->tipe }}

                    </td>

                </tr>

                <tr>

                    <th>
                        Tahun
                    </th>

                    <td>

                        {{ $kendaraan->tahun }}

                    </td>

                </tr>

                <tr>

                    <th>
                        Plat Nomor
                    </th>

                    <td>

                        <span class="badge bg-success fs-6">

                            {{ $kendaraan->nomor_polisi }}

                        </span>

                    </td>

                </tr>

                <tr>

                    <th>
                        Warna
                    </th>

                    <td>

                        {{ $kendaraan->warna }}

                    </td>

                </tr>

                <tr>

                    <th>
                        Dibuat Pada
                    </th>

                    <td>

                        {{ $kendaraan->created_at->format('d F Y H:i') }}

                    </td>

                </tr>

                <tr>

                    <th>
                        Terakhir Diubah
                    </th>

                    <td>

                        {{ $kendaraan->updated_at->format('d F Y H:i') }}

                    </td>

                </tr>

            </table>

            <div class="d-flex justify-content-between">

                <a
                    href="{{ route('kendaraan.index') }}"
                    class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

                <a
                    href="{{ route('kendaraan.edit', $kendaraan) }}"
                    class="btn btn-warning">

                    <i class="bi bi-pencil-square"></i>

                    Edit Data

                </a>

            </div>

        </div>

    </div>

</div>

@endsection