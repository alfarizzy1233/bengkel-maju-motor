@extends('layouts.app')

@section('title', 'Detail Pelanggan')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('pelanggan.index') }}">Data Pelanggan</a>
</li>

<li class="breadcrumb-item active">
    Detail Pelanggan
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm border-0">

        <div class="card-header bg-info text-white">

            <h4 class="mb-0">

                <i class="bi bi-person-vcard-fill"></i>

                Detail Data Pelanggan

            </h4>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <tr>

                    <th width="220">
                        ID Pelanggan
                    </th>

                    <td>
                        {{ $pelanggan->id }}
                    </td>

                </tr>

                <tr>

                    <th>
                        Nama Pelanggan
                    </th>

                    <td>

                        <span class="badge bg-primary fs-6">

                            {{ $pelanggan->nama }}

                        </span>

                    </td>

                </tr>

                <tr>

                    <th>
                        Alamat
                    </th>

                    <td>

                        {{ $pelanggan->alamat }}

                    </td>

                </tr>

                <tr>

                    <th>
                        Nomor HP
                    </th>

                    <td>

                        {{ $pelanggan->no_hp }}

                    </td>

                </tr>

                <tr>

                    <th>
                        Dibuat Pada
                    </th>

                    <td>

                        {{ $pelanggan->created_at->format('d F Y H:i') }}

                    </td>

                </tr>

                <tr>

                    <th>
                        Terakhir Diubah
                    </th>

                    <td>

                        {{ $pelanggan->updated_at->format('d F Y H:i') }}

                    </td>

                </tr>

            </table>

            <div class="d-flex justify-content-between">

                <a
                    href="{{ route('pelanggan.index') }}"
                    class="btn btn-secondary">

                    <i class="bi bi-arrow-left"></i>

                    Kembali

                </a>

                <a
                    href="{{ route('pelanggan.edit', $pelanggan) }}"
                    class="btn btn-warning">

                    <i class="bi bi-pencil-square"></i>

                    Edit Data

                </a>

            </div>

        </div>

    </div>

</div>

@endsection