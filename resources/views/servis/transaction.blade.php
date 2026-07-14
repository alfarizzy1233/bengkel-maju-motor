@extends('layouts.app')

@section('title', 'Workspace Transaksi Servis')

@section('breadcrumb')

<li class="breadcrumb-item">
    <a href="{{ route('dashboard') }}">Dashboard</a>
</li>

<li class="breadcrumb-item">
    <a href="{{ route('servis.index') }}">Transaksi Servis</a>
</li>

<li class="breadcrumb-item active">
    {{ $servis->kode_servis }}
</li>

@endsection

@section('content')

<div class="container-fluid">

    <div class="row">

        <div class="col-lg-8">

            @include('servis.partials.info')

            @include('servis.partials.jasa')

            @include('servis.partials.sparepart')

        </div>

        <div class="col-lg-4">

            @include('servis.partials.summary')

            @include('servis.partials.payment')

        </div>

    </div>

</div>

@endsection