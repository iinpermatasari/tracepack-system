@extends('layouts.app')

@section('title', 'Dashboard Operator 1 — Blistering')

@section('nav-menu')
    <li class="nav-item">
        <a class="nav-link active fw-semibold text-nipro" href="{{ route('operator1.dashboard') }}">
            <i class="bi bi-cpu me-1"></i> Station 1: Blistering
        </a>
    </li>
@endsection

@section('content')
    @php
        $hasNgType = filled(old('jenis_ng'));
    @endphp

    <!-- Header Info Station -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <span class="badge bg-nipro mb-1">STATION 1 &bull; BLISTER INSERT</span>
            <h4 class="fw-bold text-nipro mb-0">Input Produksi Blister</h4>
        </div>
        <div class="text-muted small">
            <i class="bi bi-calendar3 me-1"></i> {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <div class="row g-4">
        <!-- KOLOM KIRI: Form Input Produksi Blister & NG -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="fw-bold text-nipro mb-0">
                        <i class="bi bi-plus-circle-fill me-1"></i> Form Pencatatan Batch Baru
                    </h6>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('operator1.blister.store') }}" method="POST">
                        @csrf

                        <!-- Pilih Produk -->
                        <div class="mb-3">
                            <label for="product_id" class="form-label fw-semibold small">Nama Produk (Dept. 4) <span class="text-danger">*</span></label>
                            <select name="product_id" id="product_id" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Produk &amp; Ukuran --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->nama_produk }} ({{ $product->jenis_blister }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Nomor Batch & Tanggal Produksi -->
                        <div class="row g-2 mb-3">
                            <div class="col-7">
                                <label for="no_batch" class="form-label fw-semibold small">Nomor Batch / Lot <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="no_batch"
                                       id="no_batch"
                                       class="form-control text-uppercase"
                                       value="{{ old('no_batch') }}"
                                       placeholder="Cth: 26L15A"
                                       required>
                            </div>
                            <div class="col-5">
                                <label for="tanggal_produksi" class="form-label fw-semibold small">Tanggal Produksi <span class="text-danger">*</span></label>
                                <input type="date"
                                       name="tanggal_produksi"
                                       id="tanggal_produksi"
                                       class="form-control"
                                       value="{{ old('tanggal_produksi', today()->toDateString()) }}"
                                       required>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="operator_blister" class="form-label fw-semibold small">Operator Blister</label>
                                <input type="text"
                                       id="operator_blister"
                                       class="form-control bg-light text-muted"
                                       value="{{ Auth::user()->name }}"
                                       aria-describedby="operator_blister_help"
                                       readonly>
                                <div id="operator_blister_help" class="form-text small text-muted">
                                    <i class="bi bi-lock-fill me-1" aria-hidden="true"></i>Terisi otomatis dari akun Anda.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="operator_moulding" class="form-label fw-semibold small">
                                    Operator Moulding <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="operator_moulding"
                                       id="operator_moulding"
                                       class="form-control"
                                       value="{{ old('operator_moulding') }}"
                                       placeholder="Contoh: Andi"
                                       required>
                            </div>
                        </div>

                        <!-- Jumlah OK -->
                        <div class="mb-3">
                            <label for="qty_pass" class="form-label fw-semibold small">Jumlah Hasil Bagus / OK (Pcs) <span class="text-danger">*</span></label>
                            <input type="number"
                                   name="qty_pass"
                                   id="qty_pass"
                                   class="form-control"
                                   value="{{ old('qty_pass') }}"
                                   min="1"
                                   placeholder="Masukkan total pcs OK"
                                   required>
                        </div>

                        <hr class="my-3">

                        <!-- Bagian Catatan NG (Opsional) -->
                        <div class="p-3 rounded-3 bg-light border mb-4">
                            <div class="fw-semibold small text-danger mb-2">
                                <i class="bi bi-exclamation-octagon me-1"></i> Catatan Produk NG / Reject (Opsional)
                            </div>
                            <div class="row g-2">
                                <div class="col-7">
                                    <label for="jenis_ng" class="form-label small text-muted mb-1">Jenis NG</label>
                                    <select name="jenis_ng" id="jenis_ng" class="form-select form-select-sm">
                                        <option value="">-- Tidak Ada NG --</option>
                                        <option value="Benda Asing / Kotor" {{ old('jenis_ng') == 'Benda Asing / Kotor' ? 'selected' : '' }}>Benda Asing / Kotor</option>
                                        <option value="Komponen Tidak Lengkap" {{ old('jenis_ng') == 'Komponen Tidak Lengkap' ? 'selected' : '' }}>Komponen Tidak Lengkap</option>
                                        <option value="Produk Cacat / Patah / Bengkok" {{ old('jenis_ng') == 'Produk Cacat / Patah / Bengkok' ? 'selected' : '' }}>Produk Cacat / Patah / Bengkok</option>
                                        <option value="Dimensi Tidak Sesuai / Burry" {{ old('jenis_ng') == 'Dimensi Tidak Sesuai / Burry' ? 'selected' : '' }}>Dimensi Tidak Sesuai / Burry</option>
                                        <option value="Lainnya" {{ old('jenis_ng') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                </div>
                                <div class="col-5">
                                    <label for="qty_ng" class="form-label small text-muted mb-1">Jumlah NG (Pcs)</label>
                                    <input type="number"
                                           name="qty_ng"
                                           id="qty_ng"
                                           class="form-control form-select-sm"
                                           value="{{ $hasNgType ? old('qty_ng', 1) : 0 }}"
                                           min="{{ $hasNgType ? 1 : 0 }}"
                                           @disabled(! $hasNgType)>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-nipro w-100 py-2 fw-semibold rounded-3">
                            <i class="bi bi-save me-1"></i> Simpan Data Produksi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Tabel Riwayat Input Blister -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-nipro mb-0">
                        <i class="bi bi-clock-history me-1"></i> Riwayat Input Batch Terakhir
                    </h6>
                    <span class="badge bg-light text-dark border">10 Data Terbaru</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-secondary">
                                <tr>
                                    <th class="ps-3">Batch / Lot</th>
                                    <th>Produk</th>
                                    <th>Tanggal Produksi</th>
                                    <th class="text-end">Qty OK</th>
                                    <th class="text-end">Qty NG</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse ($riwayatBlister as $item)
                                    @php
                                        $totalNg = $item->ngDetails->sum('jumlah_ng');
                                    @endphp
                                    <tr>
                                        <td class="ps-3 fw-bold text-nipro">{{ $item->no_batch }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $item->product->nama_produk }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                Op. Blister: {{ $item->user->name }}
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                Op. Moulding: {{ ucwords(strtolower($item->operator_moulding)) }}
                                            </div>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_produksi)->format('d/m/Y') }}</td>
                                        <td class="text-end fw-bold text-success">{{ number_format($item->qty_pass, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            @if ($totalNg > 0)
                                                <span class="text-danger fw-semibold" title="{{ $item->ngDetails->pluck('jenis_ng')->join(', ') }}">
                                                    {{ number_format($totalNg, 0, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="text-muted">0</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-5">
                                            <i class="bi bi-inbox fs-3 d-block mb-2 opacity-50"></i>
                                            Belum ada data produksi blister yang diinput.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const jenisNgSelect = document.getElementById('jenis_ng');
            const qtyNgInput = document.getElementById('qty_ng');

            const syncNgQuantity = (focusQuantity = false) => {
                const hasNgType = jenisNgSelect.value !== '';

                qtyNgInput.disabled = !hasNgType;
                qtyNgInput.min = hasNgType ? '1' : '0';

                if (!hasNgType) {
                    qtyNgInput.value = '0';

                    return;
                }

                if (Number(qtyNgInput.value) < 1) {
                    qtyNgInput.value = '1';
                }

                if (focusQuantity) {
                    qtyNgInput.focus();
                }
            };

            jenisNgSelect.addEventListener('change', () => syncNgQuantity(true));
            syncNgQuantity();
        })();
    </script>
@endpush
