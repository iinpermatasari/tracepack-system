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
            <p class="text-muted mb-0">Catat satu box dari batch blister, lalu cetak labelnya.</p>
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
                                            $maksimalPcs = min($pcsTersisa, $batch->product->target_pcs_per_box);
                                        @endphp
                                        <option value="{{ $batch->id }}"
                                                data-max-pcs="{{ $maksimalPcs }}"
                                                data-pcs-tersisa="{{ $pcsTersisa }}"
                                                @selected(old('blister_insert_id', $batchTersedia->first()->id) == $batch->id)>
                                            {{ $batch->no_batch }} — {{ $batch->product->nama_produk }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal_packing" class="form-label fw-semibold small">
                                    Tanggal packing <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       name="tanggal_packing"
                                       id="tanggal_packing"
                                       class="form-control"
                                       value="{{ old('tanggal_packing', today()->toDateString()) }}"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="total_pcs_box" class="form-label fw-semibold small">
                                    Jumlah pcs dalam box <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       name="total_pcs_box"
                                       id="total_pcs_box"
                                       class="form-control"
                                       value="{{ old('total_pcs_box') }}"
                                       min="1"
                                       required>
                                <div id="remaining-pcs" class="form-text"></div>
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

                            <button type="submit" class="btn btn-nipro w-100 py-2 fw-semibold rounded-3">
                                <i class="bi bi-save me-1"></i> Simpan &amp; Lihat Label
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
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-secondary">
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
                                    <td>{{ $batch->tanggal_produksi }}</td>
                                    <td class="text-end pe-3 fw-semibold">{{ number_format($pcsTersisa) }}</td>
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
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-secondary">
                            <tr>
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
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada box yang dicatat akun ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const batchSelect = document.getElementById('blister_insert_id');
        const pcsInput = document.getElementById('total_pcs_box');
        const remainingPcs = document.getElementById('remaining-pcs');

        if (batchSelect && pcsInput && remainingPcs) {
            const updatePcsLimit = () => {
                const selectedBatch = batchSelect.selectedOptions[0];
                const maximumPcs = Number(selectedBatch.dataset.maxPcs);

                pcsInput.max = maximumPcs;
                remainingPcs.textContent = `Sisa batch ${selectedBatch.dataset.pcsTersisa} pcs. Maksimal ${maximumPcs} pcs untuk box ini.`;

                if (!pcsInput.value || Number(pcsInput.value) > maximumPcs) {
                    pcsInput.value = maximumPcs;
                }
            };

            batchSelect.addEventListener('change', updatePcsLimit);
            updatePcsLimit();
        }
    </script>
@endpush
