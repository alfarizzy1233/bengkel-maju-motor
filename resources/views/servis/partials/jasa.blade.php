<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-success text-white">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="bi bi-wrench-adjustable-circle"></i>

                Detail Jasa Servis

            </h5>

            <button
                class="btn btn-light btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#modalTambahJasa">

                <i class="bi bi-plus-circle"></i>

                Tambah Jasa

            </button>

        </div>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="60">No</th>

                        <th>Nama Jasa</th>

                        <th width="120">Qty</th>

                        <th width="180">Harga</th>

                        <th width="180">Subtotal</th>

                        <th width="90">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($servis->detailServis as $detail)

                        <tr>

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                {{ $detail->nama_jasa }}

                            </td>

                            <td>

                                {{ $detail->qty }}

                            </td>

                            <td>

                                {{ $detail->harga_rupiah }}

                            </td>

                            <td>

                                <strong>

                                    {{ $detail->subtotal_rupiah }}

                                </strong>

                            </td>

                            <td>

                                <form
                                    action="{{ route('detail-servis.destroy', $detail) }}"
                                    method="POST"
                                    class="d-inline form-delete">

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        class="btn btn-danger btn-sm">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="text-center text-muted">

                                Belum ada jasa servis.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- Modal Tambah Jasa -->

<div
    class="modal fade"
    id="modalTambahJasa"
    tabindex="-1">

    <div class="modal-dialog">

        <form action="{{ route('detail-servis.store', $servis) }}" method="POST">

            @csrf

            <div class="modal-content">

                <div class="modal-header bg-success text-white">

                    <h5 class="modal-title">

                        Tambah Jasa Servis

                    </h5>

                    <button
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">

                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Nama Jasa

                        </label>

                        <input
                            type="text"
                            name="nama_jasa"
                            class="form-control">

                    </div>

                    <div class="row">

                        <div class="col-md-6">

                            <label class="form-label">

                                Harga

                            </label>

                            <input
                                type="number"
                                name="harga"
                                class="form-control">

                        </div>

                        <div class="col-md-6">

                            <label class="form-label">

                                Qty

                            </label>

                            <input
                                type="number"
                                value="1"
                                min="1"
                                name="qty"
                                class="form-control">

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        class="btn btn-success">

                        <i class="bi bi-save"></i>

                        Simpan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>