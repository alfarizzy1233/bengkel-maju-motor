@extends('layouts.app')

@section('title', 'Detail Sparepart')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('sparepart.index') }}">Data Sparepart</a>
</li>

<li class="breadcrumb-item active">
    Detail Sparepart
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-info text-white">

            <h4 class="mb-0">

                <i class="bi bi-box-seam"></i>

                Detail Data Sparepart

            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="250">

                        ID Sparepart

                    </th>

                    <td>

                        {{ $sparepart->id }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Kode Sparepart

                    </th>

                    <td>

                        <span class="badge bg-dark fs-6">

                            {{ $sparepart->kode }}

                        </span>

                    </td>

                </tr>

                <tr>

                    <th>

                        Nama Sparepart

                    </th>

                    <td>

                        {{ $sparepart->nama }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Harga

                    </th>

                    <td>

                        <strong>

                            Rp {{ number_format($sparepart->harga,0,',','.') }}

                        </strong>

                    </td>

                </tr>

                <tr>

                    <th>

                        Stok

                    </th>

                    <td>

                        @if($sparepart->stok > 10)

                            <span class="badge bg-success fs-6">

                                {{ $sparepart->stok }} (Aman)

                            </span>

                        @elseif($sparepart->stok >= 5)

                            <span class="badge bg-warning text-dark fs-6">

                                {{ $sparepart->stok }} (Menipis)

                            </span>

                        @else

                            <span class="badge bg-danger fs-6">

                                {{ $sparepart->stok }} (Kritis)

                            </span>

                        @endif

                    </td>

                </tr>

                <tr>

                    <th>

                        Dibuat Pada

                    </th>

                    <td>

                        {{ $sparepart->created_at->format('d F Y H:i') }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Terakhir Diubah

                    </th>

                    <td>

                        {{ $sparepart->updated_at->format('d F Y H:i') }}

                    </td>

                </tr>

            </table>

            <div class="d-flex justify-content-between">

                <a
                    href="{{ route('sparepart.index') }}"
                    class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

                <a
                    href="{{ route('sparepart.edit', $sparepart) }}"
                    class="btn btn-warning">

                    <i class="bi bi-pencil-square"></i>

                    Edit Data

                </a>

            </div>

        </div>

    </div>

</div>

@endsection