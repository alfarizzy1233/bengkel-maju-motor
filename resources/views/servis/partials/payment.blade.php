<div class="card shadow-sm border-0">

    <div class="card-header bg-success text-white">

        <h5 class="mb-0">

            <i class="bi bi-cash-stack"></i>

            Pembayaran

        </h5>

    </div>

    <div class="card-body">

        @if($servis->pembayaran)

            <div class="alert alert-success mb-3">

                <strong>Pembayaran telah diselesaikan.</strong>

            </div>

            <table class="table table-borderless">

                <tr>

                    <th>Metode</th>

                    <td>

                        {{ $servis->pembayaran->metode_pembayaran }}

                    </td>

                </tr>

                <tr>

                    <th>Total</th>

                    <td>

                        {{ $servis->pembayaran->total_bayar_rupiah }}

                    </td>

                </tr>

                <tr>

                    <th>Dibayar</th>

                    <td>

                        {{ $servis->pembayaran->jumlah_bayar_rupiah }}

                    </td>

                </tr>

                <tr>

                    <th>Kembalian</th>

                    <td>

                        {{ $servis->pembayaran->kembalian_rupiah }}

                    </td>

                </tr>

            </table>

            <div class="d-grid">

                <a
                    href="{{ route('nota.show',$servis) }}"
                    class="btn btn-primary">

                    <i class="bi bi-printer"></i>

                    Cetak Nota

                </a>

            </div>

        @else

            <form
                action="{{ route('pembayaran.store',$servis) }}"
                method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">

                        Metode Pembayaran

                    </label>

                    <select
                        name="metode_pembayaran"
                        class="form-select @error('metode_pembayaran') is-invalid @enderror">

                        <option
                            value="Tunai"
                            @selected(old('metode_pembayaran')=='Tunai')>

                            Tunai

                        </option>

                        <option
                            value="Transfer"
                            @selected(old('metode_pembayaran')=='Transfer')>

                            Transfer

                        </option>

                        <option
                            value="QRIS"
                            @selected(old('metode_pembayaran')=='QRIS')>

                            QRIS

                        </option>
                        @error('metode_pembayaran')

                        <div class="invalid-feedback">

                            {{ $message }}

                        </div>

                        @enderror

                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Total Bayar

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        readonly
                        value="Rp {{ number_format($servis->grand_total,0,',','.') }}">

                </div>

                <div class="mb-3">

                    <label class="form-label">

                        Jumlah Dibayar

                    </label>

                    <input
                        type="number"
                        name="jumlah_bayar"
                        value="{{ old('jumlah_bayar') }}"
                        min="{{ $servis->grand_total }}"
                        class="form-control @error('jumlah_bayar') is-invalid @enderror">

                    @error('jumlah_bayar')
                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>
                    @enderror

                </div>

                <div class="d-grid">

                    <button
                        class="btn btn-success">

                        <i class="bi bi-cash-stack"></i>

                        Simpan Pembayaran

                    </button>

                </div>

            </form>

        @endif

    </div>

</div>