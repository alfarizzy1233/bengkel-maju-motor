<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-info text-white">

        <h5 class="mb-0">

            <i class="bi bi-receipt-cutoff"></i>

            Ringkasan Transaksi

        </h5>

    </div>

    <div class="card-body">

        <table class="table table-borderless mb-0">

            <tr>

                <th>Total Jasa</th>

                <td class="text-end">

                    Rp {{ number_format($servis->total_jasa, 0, ',', '.') }}

                </td>

            </tr>

            <tr>

                <th>Total Sparepart</th>

                <td class="text-end">

                    Rp {{ number_format($servis->total_sparepart, 0, ',', '.') }}

                </td>

            </tr>

            <tr>

                <td colspan="2">
                    <hr>
                </td>

            </tr>

            <tr>

                <th class="fs-5">

                    GRAND TOTAL

                </th>

                <th class="text-end fs-5 text-primary">

                    Rp {{ number_format($servis->grand_total, 0, ',', '.') }}

                </th>

            </tr>

        </table>

    </div>

</div>