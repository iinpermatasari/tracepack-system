@extends('layouts.app')

@section('title', 'Label Bulk')

@push('styles')
    <style>
        .label-page {
            max-width: 720px;
            border: 2px solid #004397;
            background: #fff;
        }

        @media print {
            @page {
                margin: 8mm;
            }

            body {
                background: #fff !important;
            }

            nav,
            .print-actions,
            .alert {
                display: none !important;
            }

            main.container {
                max-width: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .label-page {
                width: 100%;
                max-width: none;
                box-sizing: border-box;
                border: 2px solid #004397;
                box-shadow: none !important;
                margin: 0 auto !important;
                padding: 8mm !important;
                break-inside: avoid;
                page-break-inside: avoid;
                break-after: page;
                page-break-after: always;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .label-page:last-child {
                break-after: auto;
                page-break-after: auto;
            }
        }
    </style>
@endpush

@section('nav-menu')
    <li class="nav-item">
        <a class="nav-link fw-semibold text-nipro" href="{{ route('operator2.dashboard') }}">
            <i class="bi bi-box-seam me-1"></i> Kembali ke Packing
        </a>
    </li>
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2 print-actions d-print-none">
        <div>
            <h4 class="fw-bold text-nipro mb-1">Label Packing Bulk</h4>
            <p class="text-muted mb-0">{{ $boxes->count() }} label siap dicetak, satu label per halaman.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('operator2.dashboard') }}" class="btn btn-outline-secondary">
                Kembali ke Dashboard
            </a>
            <button type="button" class="btn btn-nipro" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Cetak Semua Label
            </button>
        </div>
    </div>

    @foreach ($boxes as $box)
        <section class="label-page rounded-3 shadow-sm mx-auto p-4 p-md-5 mb-4" aria-label="Label box">
            <div class="d-flex justify-content-between align-items-start border-bottom border-2 pb-3 mb-3">
                <div>
                    <div class="small fw-bold text-nipro">PT NIPRO INDONESIA JAYA</div>
                    <h5 class="fw-bold mb-0">LABEL PACKING</h5>
                </div>
                <div class="text-end">
                    <div class="small text-muted">TracePack</div>
                    <div class="small fw-bold text-nipro mt-1">ID Box: #{{ $box->id }}</div>
                    <span class="badge fw-bold border bg-white mt-1 {{ $box->status_box === 'OK' ? 'border-success text-success' : 'border-warning text-dark' }}">
                        {{ strtoupper($box->status_box) }}
                    </span>
                </div>
            </div>

            <dl class="row mb-0">
                <dt class="col-5 col-sm-4">Nama produk</dt>
                <dd class="col-7 col-sm-8 fw-semibold">{{ $box->blisterInsert->product->nama_produk }}</dd>

                <dt class="col-5 col-sm-4">Nomor batch</dt>
                <dd class="col-7 col-sm-8 fw-bold fs-5">{{ $box->blisterInsert->no_batch }}</dd>

                <dt class="col-5 col-sm-4">Tanggal packing</dt>
                <dd class="col-7 col-sm-8">{{ $box->tanggal_packing->format('d/m/Y') }}</dd>

                <dt class="col-5 col-sm-4">Jumlah isi</dt>
                <dd class="col-7 col-sm-8 fw-bold">{{ number_format($box->total_pcs_box) }} pcs</dd>

                <dt class="col-5 col-sm-4">Operator</dt>
                <dd class="col-7 col-sm-8">{{ $box->user->name }}</dd>
            </dl>
        </section>
    @endforeach
@endsection
