@extends('layouts.app')

@section('title', 'Dashboard Operator 1 — Blistering')

@section('nav-menu')
    <li class="nav-item">
        <a class="nav-link active fw-semibold text-nipro" href="{{ route('operator1.dashboard') }}">
            <i class="bi bi-cpu me-1"></i> Station 1: Blistering &amp; NG
        </a>
    </li>
@endsection

@section('content')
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

                        <!-- Nomor Batch & Shift -->
                        <div class="row g-2 mb-3">
                            <div class="col-7">
                                <label for="batch_number" class="form-label fw-semibold small">Nomor Batch / Lot <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="batch_number"
                                       id="batch_number"
                                       class="form-control text-uppercase"
                                       value="{{ old('batch_number') }}"
                                       placeholder="Cth: 26L15A"
                                       required>
                            </div>
                            <div class="col-5">
                                <label for="shift" class="form-label fw-semibold small">Shift <span class="text-danger">*</span></label>
                                <select name="shift" id="shift" class="form-select" required>
                                    <option value="1" {{ old('shift') == '1' ? 'selected' : '' }}>Shift 1</option>
                                    <option value="2" {{ old('shift') == '2' ? 'selected' : '' }}>Shift 2</option>
                                    <option value="3" {{ old('shift') == '3' ? 'selected' : '' }}>Shift 3</option>
                                </select>
                            </div>
                        </div>

                        <!-- Jumlah OK -->
                        <div class="mb-3">
                            <label for="qty_ok" class="form-label fw-semibold small">Jumlah Hasil Bagus / OK (Pcs) <span class="text-danger">*</span></label>
                            <input type="number"
                                   name="qty_ok"
                                   id="qty_ok"
                                   class="form-control"
                                   value="{{ old('qty_ok') }}"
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
                                        <option value="Seal Bocor / Terbuka" {{ old('jenis_ng') == 'Seal Bocor / Terbuka' ? 'selected' : '' }}>Seal Bocor / Terbuka</option>
                                        <option value="Blister Penyok / Sobek" {{ old('jenis_ng') == 'Blister Penyok / Sobek' ? 'selected' : '' }}>Blister Penyok / Sobek</option>
                                        <option value="Benda Asing / Kotor" {{ old('jenis_ng') == 'Benda Asing / Kotor' ? 'selected' : '' }}>Benda Asing / Kotor</option>
                                        <option value="Komponen Tidak Lengkap" {{ old('jenis_ng') == 'Komponen Tidak Lengkap' ? 'selected' : '' }}>Komponen Tidak Lengkap</option>
                                        <option value="Cetakan / Printing Buram" {{ old('jenis_ng') == 'Cetakan / Printing Buram' ? 'selected' : '' }}>Cetakan / Printing Buram</option>
                                    </select>
                                </div>
                                <div class="col-5">
                                    <label for="qty_ng" class="form-label small text-muted mb-1">Jumlah NG (Pcs)</label>
                                    <input type="number"
                                           name="qty_ng"
                                           id="qty_ng"
                                           class="form-control form-select-sm"
                                           value="{{ old('qty_ng', 0) }}"
                                           min="0">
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
                                    <th class="text-center">Shift</th>
                                    <th class="text-end">Qty OK</th>
                                    <th class="text-end">Qty NG</th>
                                    <th class="text-center pe-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse ($riwayatBlister as $item)
                                    @php
                                        $totalNg = $item->ngDetails->sum('qty_ng');
                                    @endphp
                                    <tr>
                                        <td class="ps-3 fw-bold text-nipro">{{ $item->batch_number }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark">{{ $item->product->nama_produk }}</div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                {{ $item->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary-subtle text-dark">S{{ $item->shift }}</span>
                                        </td>
                                        <td class="text-end fw-bold text-success">{{ number_format($item->qty_ok) }}</td>
                                        <td class="text-end">
                                            @if ($totalNg > 0)
                                                <span class="text-danger fw-semibold" title="{{ $item->ngDetails->pluck('jenis_ng')->join(', ') }}">
                                                    {{ number_format($totalNg) }}
                                                </span>
                                            @else
                                                <span class="text-muted">0</span>
                                            @endif
                                        </td>
                                        <td class="text-center pe-3">
                                            @if ($item->status === 'ready_to_pack')
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                                    Siap Packing
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                                    Selesai
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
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