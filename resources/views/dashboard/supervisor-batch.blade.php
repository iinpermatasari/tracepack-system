@extends('layouts.app')

@section('title', 'Trace Batch')

@section('nav-menu')
    @include('dashboard.partials.supervisor-nav')
@endsection

@push('styles')
    <style>
        .trace-timeline {
            position: relative;
            padding-left: 3.25rem;
        }

        .trace-timeline::before {
            position: absolute;
            top: 1rem;
            bottom: 1rem;
            left: 15px;
            width: 2px;
            background: #dee2e6;
            content: "";
        }

        .trace-timeline__step {
            position: relative;
        }

        .trace-timeline__number {
            position: absolute;
            top: 1rem;
            left: -3.25rem;
            z-index: 1;
            display: grid;
            width: 2rem;
            height: 2rem;
            place-items: center;
            border-radius: 50%;
            background: #004397;
            color: #ffffff;
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
        <div>
            <a href="{{ route('supervisor.dashboard') }}" class="small text-nipro text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke monitoring
            </a>
            <h4 class="fw-bold text-nipro mt-2 mb-1">Trace batch {{ $batch->no_batch }}</h4>
            <p class="text-muted mb-0">{{ $batch->product->nama_produk }} · {{ $batch->product->jenis_blister }}</p>
        </div>
        <a href="{{ route('supervisor.report', ['q' => $batch->no_batch, 'detail' => 1]) }}" class="btn btn-outline-primary">
            <i class="bi bi-download me-1"></i> Unduh laporan batch
        </a>
    </div>

    <div class="trace-timeline">
        <section class="trace-timeline__step mb-4" aria-labelledby="moulding-heading">
            <span class="trace-timeline__number" aria-hidden="true">1</span>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 id="moulding-heading" class="fw-bold text-nipro mb-0">Tahap 1: Moulding</h5>
                </div>
                <div class="card-body">
                    <div class="small text-muted mb-1">Tanggal produksi</div>
                    <div class="fw-semibold mb-3">
                        {{ \Carbon\Carbon::parse($batch->tanggal_produksi)->format('d/m/Y') }}
                    </div>
                    <div class="small text-muted mb-1">Operator Moulding</div>
                    <div class="fw-semibold">{{ ucwords(strtolower($batch->operator_moulding)) }}</div>
                </div>
            </div>
        </section>

        <section class="trace-timeline__step mb-4" aria-labelledby="blister-heading">
            <span class="trace-timeline__number" aria-hidden="true">2</span>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 id="blister-heading" class="fw-bold text-nipro mb-0">Tahap 2: Blister Insert</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="small text-muted mb-1">Nomor batch</div>
                            <div class="fw-semibold">{{ $batch->no_batch }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-muted mb-1">Operator Blister</div>
                            <div class="fw-semibold">{{ ucwords(strtolower($batch->user->name)) }}</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-muted mb-1">Hasil OK</div>
                            <div class="fw-semibold text-success">{{ number_format($batch->qty_pass, 0, ',', '.') }} pcs</div>
                        </div>
                        <div class="col-md-6">
                            <div class="small text-muted mb-1">Hasil NG</div>
                            <div class="fw-semibold text-danger">{{ number_format($batch->qty_ng, 0, ',', '.') }} pcs</div>
                        </div>
                    </div>

                    <h6 class="fw-semibold mb-2">Rincian NG</h6>
                    @forelse ($batch->ngDetails as $detail)
                        <div class="d-flex justify-content-between border-top py-2 small">
                            <span>{{ $detail->jenis_ng }}</span>
                            <span class="fw-semibold">{{ number_format($detail->jumlah_ng, 0, ',', '.') }} pcs</span>
                        </div>
                    @empty
                        <p class="small text-muted mb-0">Tidak ada rincian NG untuk batch ini.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="trace-timeline__step" aria-labelledby="packing-heading">
            <span class="trace-timeline__number" aria-hidden="true">3</span>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between gap-2">
                    <h5 id="packing-heading" class="fw-bold text-nipro mb-0">Tahap 3: Packing</h5>
                    <span class="small text-muted">
                        {{ number_format($packedPcs, 0, ',', '.') }}
                        / {{ number_format($batch->qty_pass, 0, ',', '.') }} pcs dalam box
                        · {{ number_format($remainingPcs, 0, ',', '.') }} pcs tersisa
                    </span>
                </div>
                <div class="card-body border-bottom d-flex flex-wrap gap-4" role="group" aria-label="Ringkasan status box">
                    <dl class="mb-0">
                        <dt class="small text-muted fw-normal">Box OK</dt>
                        <dd class="mb-0">
                            <span class="badge text-bg-success">{{ number_format($okBoxCount, 0, ',', '.') }}</span>
                        </dd>
                    </dl>
                    <dl class="mb-0">
                        <dt class="small text-muted fw-normal">Box Rework</dt>
                        <dd class="mb-0">
                            <span class="badge text-bg-warning">{{ number_format($reworkBoxCount, 0, ',', '.') }}</span>
                        </dd>
                    </dl>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-secondary">
                            <tr>
                                <th class="ps-3">ID box</th>
                                <th>Tanggal packing</th>
                                <th class="text-end">Jumlah pcs</th>
                                <th>Status</th>
                                <th class="pe-3">Operator 2</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($batch->boxes as $box)
                                <tr>
                                    <td class="ps-3 fw-semibold">#{{ $box->id }}</td>
                                    <td>{{ $box->tanggal_packing->format('d/m/Y') }}</td>
                                    <td class="text-end">{{ number_format($box->total_pcs_box, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $box->status_box === 'OK' ? 'text-bg-success' : 'text-bg-warning' }}">
                                            {{ $box->status_box }}
                                        </span>
                                    </td>
                                    <td class="pe-3">{{ ucwords(strtolower($box->user->name)) }}</td>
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
            </div>
        </section>
    </div>
@endsection
