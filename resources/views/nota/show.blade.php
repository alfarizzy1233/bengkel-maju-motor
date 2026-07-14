<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>Nota Servis</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <style>

        body{

            font-size:14px;

            background:white;

        }

        .header{

            border-bottom:3px solid black;

            margin-bottom:20px;

            padding-bottom:10px;

        }

        .header h2{

            margin:0;

            font-weight:bold;

        }

        table td,
        table th{

            vertical-align:middle;

        }

        @media print{

            .no-print{

                display:none;

            }

        }

    </style>

</head>

<body>

<div class="container mt-4">

    <div class="header">

        <div class="row">

            <div class="col-8">

                <h2>BENGKEL MAJU MOTOR</h2>

                <p class="mb-0">

                    Jl. Contoh No.123

                </p>

                <p class="mb-0">

                    Telp : 0812-3456-7890

                </p>

            </div>

            <div class="col-4 text-end">

                <h5>

                    NOTA SERVIS

                </h5>

                <strong>

                    {{ $servis->kode_servis }}

                </strong>

            </div>

        </div>

    </div>

    <table class="table table-borderless">

        <tr>

            <td width="150">

                Pelanggan

            </td>

            <td>

                :

            </td>

            <td>

                {{ $servis->pelanggan->nama }}

            </td>

            <td width="150">

                Tanggal

            </td>

            <td>

                :

            </td>

            <td>

                {{ $servis->tanggal_servis->format('d-m-Y') }}

            </td>

        </tr>

        <tr>

            <td>

                Kendaraan

            </td>

            <td>

                :

            </td>

            <td>

                {{ $servis->kendaraan->identitas }}

            </td>

            <td>

                Mekanik

            </td>

            <td>

                :

            </td>

            <td>

                {{ $servis->mekanik->nama }}

            </td>

        </tr>

    </table>

    <h5>

        Detail Jasa

    </h5>

    <table class="table table-bordered">

        <thead>

        <tr>

            <th>No</th>

            <th>Nama Jasa</th>

            <th>Qty</th>

            <th>Harga</th>

            <th>Subtotal</th>

        </tr>

        </thead>

        <tbody>

        @foreach($servis->detailServis as $item)

            <tr>

                <td>

                    {{ $loop->iteration }}

                </td>

                <td>

                    {{ $item->nama_jasa }}

                </td>

                <td>

                    {{ $item->qty }}

                </td>

                <td>

                    Rp {{ number_format($item->harga,0,',','.') }}

                </td>

                <td>

                    Rp {{ number_format($item->subtotal,0,',','.') }}

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

    <h5>

        Detail Sparepart

    </h5>

    <table class="table table-bordered">

        <thead>

        <tr>

            <th>No</th>

            <th>Sparepart</th>

            <th>Qty</th>

            <th>Harga</th>

            <th>Subtotal</th>

        </tr>

        </thead>

        <tbody>

        @foreach($servis->detailSpareparts as $item)

            <tr>

                <td>

                    {{ $loop->iteration }}

                </td>

                <td>

                    {{ $item->sparepart->nama }}

                </td>

                <td>

                    {{ $item->qty }}

                </td>

                <td>

                    Rp {{ number_format($item->harga,0,',','.') }}

                </td>

                <td>

                    Rp {{ number_format($item->subtotal,0,',','.') }}

                </td>

            </tr>

        @endforeach

        </tbody>

    </table>

    <div class="row">

        <div class="col-7">

        </div>

        <div class="col-5">

            <table class="table">

                <tr>

                    <th>

                        Total Jasa

                    </th>

                    <td class="text-end">

                        Rp {{ number_format($servis->total_jasa,0,',','.') }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Total Sparepart

                    </th>

                    <td class="text-end">

                        Rp {{ number_format($servis->total_sparepart,0,',','.') }}

                    </td>

                </tr>

                <tr>

                    <th>

                        GRAND TOTAL

                    </th>

                    <th class="text-end">

                        Rp {{ number_format($servis->grand_total,0,',','.') }}

                    </th>

                </tr>

                <tr>

                    <th>

                        Dibayar

                    </th>

                    <td class="text-end">

                        Rp {{ number_format($servis->pembayaran->jumlah_bayar,0,',','.') }}

                    </td>

                </tr>

                <tr>

                    <th>

                        Kembalian

                    </th>

                    <td class="text-end">

                        Rp {{ number_format($servis->pembayaran->kembalian,0,',','.') }}

                    </td>

                </tr>

            </table>

        </div>

    </div>

    <div class="text-center mt-5">

        <p>

            Terima kasih atas kepercayaan Anda.

        </p>

    </div>

    <div class="text-center no-print">

        <button
            class="btn btn-primary"
            onclick="window.print()">

            Cetak Nota

        </button>
        <a
            href="{{ route('nota.pdf',$servis) }}"
            class="btn btn-danger">

            Download PDF

        </a>

        <a
            href="{{ route('servis.transaction',$servis) }}"
            class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>

</body>

</html>