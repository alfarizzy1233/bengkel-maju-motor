<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<style>

body{
    font-family: DejaVu Sans, sans-serif;
    font-size:12px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table,th,td{
    border:1px solid black;
}

th,td{
    padding:6px;
}

h2{
    text-align:center;
}

</style>

</head>

<body>

<h2>

LAPORAN TRANSAKSI SERVIS

</h2>

<table>

<thead>

<tr>

<th>No</th>

<th>Kode</th>

<th>Tanggal</th>

<th>Pelanggan</th>

<th>Status</th>

<th>Total</th>

</tr>

</thead>

<tbody>

@foreach($laporan as $item)

<tr>

<td>

{{ $loop->iteration }}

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

{{ $item->status }}

</td>

<td>

Rp {{ number_format($item->grand_total,0,',','.') }}

</td>

</tr>

@endforeach

</tbody>

</table>

<h3>

Total Pendapatan :

Rp {{ number_format($totalPendapatan,0,',','.') }}

</h3>

</body>

</html>