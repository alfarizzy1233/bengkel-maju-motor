<div class="card shadow-sm border-0 mb-4">

    <div class="card-header bg-warning">

        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="bi bi-box-seam"></i>

                Detail Sparepart

            </h5>

            <button
                class="btn btn-dark btn-sm"
                data-bs-toggle="modal"
                data-bs-target="#modalSparepart">

                <i class="bi bi-plus-circle"></i>

                Tambah Sparepart

            </button>

        </div>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="50">No</th>

                        <th>Sparepart</th>

                        <th width="90">Qty</th>

                        <th width="150">Harga</th>

                        <th width="150">Subtotal</th>

                        <th width="80">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($servis->detailSpareparts as $detail)

                        <tr>

                            <td>

                                {{ $loop->iteration }}

                            </td>

                            <td>

                                {{ $detail->sparepart->nama }}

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
                                    action="{{ route('detail-sparepart.destroy',$detail) }}"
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

                                Belum ada sparepart.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<div
    class="modal fade"
    id="modalSparepart"
    tabindex="-1">

    <div class="modal-dialog">

        <form
            action="{{ route('detail-sparepart.store',$servis) }}"
            method="POST">

            @csrf

            <div class="modal-content">

                <div class="modal-header bg-warning">

                    <h5 class="modal-title">

                        Tambah Sparepart

                    </h5>

                    <button
                        class="btn-close"
                        data-bs-dismiss="modal">

                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">

                            Sparepart

                        </label>

                        <select
                            name="sparepart_id"
                            class="form-select">

                            @foreach($spareparts as $item)

                                <option
                                    value="{{ $item->id }}">

                                    {{ $item->nama }}

                                    (Stok :
                                    {{ $item->stok }})

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="mb-3">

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

                <div class="modal-footer">

                    <button
                        class="btn btn-warning">

                        Simpan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>