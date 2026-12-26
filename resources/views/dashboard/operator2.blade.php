@extends('layouts.app')

@section('title', 'Dashboard Operator 2 — Packing')

@section('nav-menu')
    <li class="nav-item">
        <a class="nav-link active fw-semibold text-nipro" href="{{ route('operator2.dashboard') }}">
            <i class="bi bi-box-seam me-1"></i> Station 2: Packing &amp; Label
        </a>
    </li>
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
        <div>
            <h4 class="fw-bold text-nipro mb-1">Packing Box</h4>
            <p class="text-muted mb-0">Catat box dari batch blister, lalu cetak labelnya.</p>
        </div>
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-nipro mb-0">
                        <i class="bi bi-box2 me-1"></i> Catat Box Baru
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if ($batchTersedia->isEmpty())
                        <div class="alert alert-light border mb-0" role="status">
                            <strong>Tidak ada batch yang menunggu packing.</strong>
                            <div class="small text-muted mt-1">
                                Batch akan muncul di sini setelah hasil produksi OK dicatat oleh Operator 1.
                            </div>
                        </div>
                    @else
                        <form action="{{ route('operator2.boxes.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="blister_insert_id" class="form-label fw-semibold small">
                                    Batch blister <span class="text-danger">*</span>
                                </label>
                                <select name="blister_insert_id" id="blister_insert_id" class="form-select" required>
                                    @foreach ($batchTersedia as $batch)
                                        @php
                                            $sudahDipacking = $batch->boxes_sum_total_pcs_box ?? 0;
                                            $pcsTersisa = $batch->qty_pass - $sudahDipacking;
                                        @endphp
                                        <option value="{{ $batch->id }}"
                                                data-kapasitas-box="{{ min(50, $batch->product->target_pcs_per_box) }}"
                                                data-sisa="{{ $pcsTersisa }}"
                                                data-tanggal-produksi="{{ $batch->tanggal_produksi }}"
                                                @selected(old('blister_insert_id', $batchTersedia->first()->id) == $batch->id)>
                                            {{ $batch->no_batch }} — {{ $batch->product->nama_produk }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label for="qty_per_box" class="form-label fw-semibold small">
                                        Pcs / box <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                           name="qty_per_box"
                                           id="qty_per_box"
                                           class="form-control"
                                           value="{{ old('qty_per_box', 50) }}"
                                           min="1"
                                           max="50"
                                           required>
                                </div>
                                <div class="col-md-4">
                                    <label for="jumlah_box" class="form-label fw-semibold small">
                                        Jml box <span class="text-danger">*</span>
                                    </label>
                                    <input type="number"
                                           name="jumlah_box"
                                           id="jumlah_box"
                                           class="form-control"
                                           value="{{ old('jumlah_box', 1) }}"
                                           min="1"
                                           required>
                                </div>
                                <div class="col-md-4">
                                    <label for="tanggal_packing" class="form-label fw-semibold small">
                                        Tgl packing <span class="text-danger">*</span>
                                    </label>
                                    <input type="date"
                                           name="tanggal_packing"
                                           id="tanggal_packing"
                                           class="form-control"
                                           value="{{ old('tanggal_packing', $batchTersedia->first()->tanggal_produksi) }}"
                                           data-keep-date="{{ old('tanggal_packing') ? 'true' : 'false' }}"
                                           required>
                                </div>
                            </div>

                            <input type="hidden" name="pack_semua_sisa" id="pack_semua_sisa" value="0">

                            <div class="mb-3">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="pack-all-remaining">
                                    Pack Semua Sisa
                                </button>
                                <div class="mt-2">
                                    <div id="packing-preview" class="form-text" aria-live="polite"></div>
                                    <div id="packing-warning" class="small text-danger" role="alert"></div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="status_box" class="form-label fw-semibold small">
                                    Status box <span class="text-danger">*</span>
                                </label>
                                <select name="status_box" id="status_box" class="form-select" required>
                                    <option value="OK" @selected(old('status_box', 'OK') === 'OK')>OK</option>
                                    <option value="Rework" @selected(old('status_box') === 'Rework')>Rework</option>
                                </select>
                            </div>

                            <button type="submit" id="save-packing" class="btn btn-nipro w-100 py-2 fw-semibold rounded-3">
                                <i class="bi bi-save me-1"></i> Simpan &amp; Cetak Label
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-nipro mb-0">
                        <i class="bi bi-list-check me-1"></i> Batch Menunggu Packing
                    </h6>
                </div>
                <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="sticky-top bg-white small text-secondary">
                            <tr>
                                <th class="ps-3">Batch / Produk</th>
                                <th>Tanggal produksi</th>
                                <th class="text-end pe-3">Sisa pcs</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($batchTersedia as $batch)
                                @php
                                    $sudahDipacking = $batch->boxes_sum_total_pcs_box ?? 0;
                                    $pcsTersisa = $batch->qty_pass - $sudahDipacking;
                                    $persentasePacking = (int) round(($sudahDipacking / $batch->qty_pass) * 100);
                                @endphp
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold text-nipro">{{ $batch->no_batch }}</div>
                                        <div class="text-muted">{{ $batch->product->nama_produk }}</div>
                                        <div class="progress mt-2" role="progressbar"
                                             aria-label="Persentase batch yang sudah dipacking"
                                             aria-valuenow="{{ $persentasePacking }}" aria-valuemin="0" aria-valuemax="100"
                                             style="height: 4px;">
                                            <div class="progress-bar bg-nipro" style="width: {{ $persentasePacking }}%"></div>
                                        </div>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($batch->tanggal_produksi)->format('d/m/Y') }}</td>
                                    <td class="text-end pe-3 fw-semibold">{{ number_format($pcsTersisa, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        Tidak ada sisa pcs yang perlu dipacking.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-nipro mb-0">
                        <i class="bi bi-clock-history me-1"></i> Box Terakhir Saya
                    </h6>
                </div>
                @if ($riwayatBox->isNotEmpty())
                    <form action="{{ route('operator2.boxes.labels.bulk') }}" method="GET" id="bulk-label-form">
                        <div class="d-flex justify-content-end px-3 py-2">
                            <button type="submit" class="btn btn-sm btn-outline-primary" id="print-selected" disabled>
                                <i class="bi bi-printer me-1"></i> Cetak Terpilih
                            </button>
                        </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-secondary">
                            <tr>
                                <th class="ps-3" scope="col">
                                    <div class="form-check mb-0">
                                        <input type="checkbox"
                                               class="form-check-input"
                                               id="select-all-boxes"
                                               aria-label="Pilih semua box di halaman ini">
                                        <label class="form-check-label text-nowrap" for="select-all-boxes">Pilih Semua</label>
                                    </div>
                                </th>
                                <th scope="col" class="text-nowrap">ID Box</th>
                                <th class="ps-3">Batch / Produk</th>
                                <th class="text-end">Pcs</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Label</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($riwayatBox as $box)
                                <tr>
                                    <td class="ps-3">
                                        <input type="checkbox"
                                               class="form-check-input bulk-label-checkbox"
                                               name="boxes[]"
                                               value="{{ $box->id }}"
                                               aria-label="Pilih box #{{ $box->id }} batch {{ $box->blisterInsert->no_batch }}">
                                    </td>
                                    <td class="fw-semibold text-nowrap">#{{ $box->id }}</td>
                                    <td class="ps-3">
                                        <div class="fw-semibold text-nipro">{{ $box->blisterInsert->no_batch }}</div>
                                        <div class="text-muted">{{ $box->blisterInsert->product->nama_produk }}</div>
                                    </td>
                                    <td class="text-end">{{ number_format($box->total_pcs_box) }}</td>
                                    <td>
                                        <span class="badge {{ $box->status_box === 'OK' ? 'text-bg-success' : 'text-bg-warning' }}">
                                            {{ $box->status_box }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('operator2.boxes.label', $box) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           aria-label="Lihat label untuk batch {{ $box->blisterInsert->no_batch }}">
                                            <i class="bi bi-printer"></i> Cetak
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada box yang dicatat akun ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                    </form>
                    <div class="px-3 py-3 border-top bg-light d-flex flex-wrap justify-content-end">
                        {{ $riwayatBox->links() }}
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <tbody>
                                <tr>
                                    <td class="text-center text-muted py-4">
                                        Belum ada box yang dicatat akun ini.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const batchSelect = document.getElementById('blister_insert_id');
        const qtyPerBoxInput = document.getElementById('qty_per_box');
        const boxCountInput = document.getElementById('jumlah_box');
        const packingDateInput = document.getElementById('tanggal_packing');
        const packAllInput = document.getElementById('pack_semua_sisa');
        const packAllButton = document.getElementById('pack-all-remaining');
        const packingPreview = document.getElementById('packing-preview');
        const packingWarning = document.getElementById('packing-warning');
        const savePackingButton = document.getElementById('save-packing');

        if (batchSelect && qtyPerBoxInput && boxCountInput && packingDateInput) {
            const selectedBatch = () => batchSelect.selectedOptions[0];
            const updatePackingPreview = () => {
                const batch = selectedBatch();
                const remainingPcs = Number(batch.dataset.sisa);
                const qtyPerBox = Number(qtyPerBoxInput.value) || 0;
                const boxCount = Number(boxCountInput.value) || 0;
                const isPackingAll = packAllInput.value === '1';
                const totalPcs = isPackingAll ? remainingPcs : qtyPerBox * boxCount;
                const estimatedRemaining = remainingPcs - totalPcs;
                const isInvalid = !Number.isInteger(qtyPerBox)
                    || qtyPerBox < 1
                    || qtyPerBox > Number(batch.dataset.kapasitasBox)
                    || !Number.isInteger(boxCount)
                    || boxCount < 1
                    || totalPcs > remainingPcs;

                packingPreview.textContent = `Total pcs terpakai: ${totalPcs.toLocaleString('id-ID')} pcs. Estimasi sisa batch setelah simpan: ${estimatedRemaining.toLocaleString('id-ID')} pcs.`;
                packingWarning.textContent = totalPcs > remainingPcs
                    ? 'Jumlah pcs melebihi sisa batch. Kurangi jumlah box atau gunakan Pack Semua Sisa.'
                    : qtyPerBox > Number(batch.dataset.kapasitasBox)
                        ? `Jumlah pcs per box tidak boleh melebihi kapasitas produk (${batch.dataset.kapasitasBox} pcs).`
                        : '';
                savePackingButton.disabled = isInvalid;
            };

            const updateSelectedBatch = () => {
                const batch = selectedBatch();
                const capacity = Number(batch.dataset.kapasitasBox);
                const remaining = Number(batch.dataset.sisa);

                packingDateInput.value = batch.dataset.tanggalProduksi;
                qtyPerBoxInput.value = Math.min(capacity, remaining);
                boxCountInput.value = 1;
                if (packAllInput) {
                    packAllInput.value = '0';
                }
                updatePackingPreview();
            };

            if (packingDateInput.dataset.keepDate !== 'true') {
                packingDateInput.value = selectedBatch().dataset.tanggalProduksi;
            }

            if (!qtyPerBoxInput.value) {
                qtyPerBoxInput.value = Math.min(
                    Number(selectedBatch().dataset.kapasitasBox),
                    Number(selectedBatch().dataset.sisa),
                );
            }

            batchSelect.addEventListener('change', updateSelectedBatch);
            qtyPerBoxInput.addEventListener('input', () => {
                packAllInput.value = '0';
                updatePackingPreview();
            });
            boxCountInput.addEventListener('input', () => {
                packAllInput.value = '0';
                updatePackingPreview();
            });
            packAllButton.addEventListener('click', () => {
                const batch = selectedBatch();
                const capacity = Number(batch.dataset.kapasitasBox);
                const remaining = Number(batch.dataset.sisa);

                qtyPerBoxInput.value = capacity;
                boxCountInput.value = Math.ceil(remaining / capacity);
                packAllInput.value = '1';
                updatePackingPreview();
            });

            updatePackingPreview();
        }

        const bulkLabelForm = document.getElementById('bulk-label-form');
        const printSelectedButton = document.getElementById('print-selected');
        const selectAllBoxesCheckbox = document.getElementById('select-all-boxes');
        if (bulkLabelForm && printSelectedButton && selectAllBoxesCheckbox) {
            const updatePrintSelectedButton = () => {
                const checkboxes = [...bulkLabelForm.querySelectorAll('.bulk-label-checkbox')];
                const selectedCount = checkboxes.filter((checkbox) => checkbox.checked).length;

                printSelectedButton.disabled = selectedCount === 0;
                selectAllBoxesCheckbox.checked = checkboxes.length > 0 && selectedCount === checkboxes.length;
                selectAllBoxesCheckbox.indeterminate = selectedCount > 0 && selectedCount < checkboxes.length;
            };

            bulkLabelForm.addEventListener('change', updatePrintSelectedButton);
            selectAllBoxesCheckbox.addEventListener('change', () => {
                bulkLabelForm.querySelectorAll('.bulk-label-checkbox').forEach((checkbox) => {
                    checkbox.checked = selectAllBoxesCheckbox.checked;
                });
                updatePrintSelectedButton();
            });
            updatePrintSelectedButton();
        }
    </script>
@endpush
