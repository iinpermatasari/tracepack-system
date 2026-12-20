@extends('layouts.app')

@section('title', 'Trace Batch')

@section('nav-menu')
    <li class="nav-item">
        <a class="nav-link active fw-semibold text-nipro" href="{{ route('supervisor.dashboard') }}">
            <i class="bi bi-graph-up-arrow me-1"></i> Monitoring &amp; Traceability
        </a>
    </li>
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
        <div>
            <a href="{{ route('supervisor.dashboard') }}" class="small text-nipro text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke monitoring
            </a>
            <h4 class="fw-bold text-nipro mt-2 mb-1">Trace batch {{ $batch->no_batch }}</h4>
            <p class="text-muted mb-0">{{ $batch->product->nama_produk }} · {{ $batch->product->jenis_blister }}</p>
        </div>
        <a href="{{ route('supervisor.report', ['q' => $batch->no_batch]) }}" class="btn btn-outline-primary">
            <i class="bi bi-download me-1"></i> Unduh laporan batch
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Tanggal produksi</div>
                    <div class="fw-semibold mt-1">{{ $batch->tanggal_produksi }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Operator moulding</div>
                    <div class="fw-semibold mt-1">{{ $batch->operator_moulding }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Hasil OK</div>
                    <div class="fs-5 fw-bold text-success mt-1">{{ number_format($batch->qty_pass) }} pcs</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Hasil NG</div>
                    <div class="fs-5 fw-bold text-danger mt-1">{{ number_format($batch->qty_ng) }} pcs</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-2">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Sisa belum packing</div>
                    <div class="fs-5 fw-bold text-dark mt-1">{{ number_format($remainingPcs) }} pcs</div>
                </div>
            </div>
        </div>
    </div>

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="boxes-heading">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between gap-2">
            <h5 id="boxes-heading" class="fw-bold text-nipro mb-0">Riwayat box</h5>
            <span class="small text-muted">{{ number_format($packedPcs) }} pcs tercatat dalam box</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-secondary">
                    <tr>
                        <th class="ps-3">ID box</th>
                        <th>Tanggal packing</th>
                        <th class="text-end">Jumlah pcs</th>
                        <th>Status</th>
                        <th class="pe-3">Operator packing</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($batch->boxes as $box)
                        <tr>
                            <td class="ps-3 fw-semibold">#{{ $box->id }}</td>
                            <td>{{ $box->tanggal_packing }}</td>
                            <td class="text-end">{{ number_format($box->total_pcs_box) }}</td>
                            <td>
                                <span class="badge {{ $box->status_box === 'OK' ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $box->status_box }}
                                </span>
                            </td>
                            <td class="pe-3">{{ $box->user->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada box yang dicatat untuk batch ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="card border-0 shadow-sm" aria-labelledby="ng-heading">
        <div class="card-header bg-white py-3">
            <h5 id="ng-heading" class="fw-bold text-nipro mb-0">Rincian produk NG</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-secondary">
                    <tr>
                        <th class="ps-3">Jenis NG</th>
                        <th class="text-end pe-3">Jumlah (pcs)</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($batch->ngDetails as $detail)
                        <tr>
                            <td class="ps-3">{{ $detail->jenis_ng }}</td>
                            <td class="text-end pe-3">{{ number_format($detail->jumlah_ng) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">
                                Tidak ada rincian NG untuk batch ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
