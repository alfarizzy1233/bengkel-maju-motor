<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">

            <i class="bi bi-info-circle"></i>

            Informasi Transaksi Servis

        </h5>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">

                    Kode Servis

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $servis->kode_servis }}"
                    readonly>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">

                    Status

                </label>

                <div>

                    @switch($servis->status)

                        @case('Menunggu')

                            <span class="badge bg-secondary fs-6">
                                Menunggu
                            </span>

                        @break

                        @case('Diproses')

                            <span class="badge bg-warning text-dark fs-6">
                                Diproses
                            </span>

                        @break

                        @case('Selesai')

                            <span class="badge bg-success fs-6">
                                Selesai
                            </span>

                        @break

                        @case('Dibayar')

                            <span class="badge bg-primary fs-6">
                                Dibayar
                            </span>

                        @break

                    @endswitch

                </div>

            </div>

        </div>

        <div class="row">

            <div class="col-md-4 mb-3">

                <label class="form-label fw-bold">

                    Tanggal Servis

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $servis->tanggal_servis->format('d F Y') }}"
                    readonly>

            </div>

            <div class="col-md-8 mb-3">

                <label class="form-label fw-bold">

                    Pelanggan

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $servis->pelanggan->nama }}"
                    readonly>

            </div>

        </div>

        <div class="row">

            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">

                    Kendaraan

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $servis->kendaraan->identitas }}"
                    readonly>

            </div>

            <div class="col-md-6 mb-3">

                <label class="form-label fw-bold">

                    Mekanik

                </label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $servis->mekanik->nama_lengkap }}"
                    readonly>

            </div>

        </div>

        <div class="mb-3">

            <label class="form-label fw-bold">

                Keluhan Pelanggan

            </label>

            <textarea
                class="form-control"
                rows="3"
                readonly>{{ $servis->keluhan }}</textarea>

        </div>

        <div class="mb-0">

            <label class="form-label fw-bold">

                Diagnosa

            </label>

            <textarea
                class="form-control"
                rows="3"
                readonly>{{ $servis->diagnosa ?? '-' }}</textarea>

        </div>

    </div>

</div>