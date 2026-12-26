@extends('layouts.app')

@section('title', 'Dashboard Supervisor')

@section('nav-menu')
    @include('dashboard.partials.supervisor-nav')
@endsection

@push('styles')
    <style>
        .operator-role-label {
            display: inline-block;
            min-width: 70px;
        }

        .monitoring-pagination .pagination {
            margin-bottom: 0;
        }

        .monitoring-pagination .page-link {
            color: #004397;
        }

        .monitoring-pagination .page-item.active .page-link {
            background-color: #004397;
            border-color: #004397;
            color: #ffffff;
        }

        .monitoring-pagination .page-link:focus {
            box-shadow: 0 0 0 0.25rem rgba(0, 67, 151, 0.25);
        }

        .ng-chart-visual {
            flex: 0 0 180px;
            height: 180px;
            position: relative;
            width: 180px;
        }

        .ng-chart-legend {
            max-height: 220px;
            min-width: 0;
            overflow-y: auto;
        }

        .ng-chart-legend-item {
            border-bottom: 1px solid #e8edf2;
            padding: 0.3rem 0;
        }

        .ng-chart-legend-item:last-child {
            border-bottom: 0;
        }

        .ng-chart-legend-label {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .ng-chart-swatch {
            border-radius: 50%;
            flex: 0 0 9px;
            height: 9px;
            width: 9px;
        }

        @media (max-width: 575.98px) {
            .ng-chart-layout {
                flex-direction: column;
            }

            .ng-chart-legend {
                max-height: 180px;
                width: 100%;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $hasProductionDateFilter = ! empty($filters['from']) || ! empty($filters['to']);
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-nipro mb-1">Monitoring Produksi</h4>
            <p class="text-muted mb-0">Pantau hasil blister dan telusuri riwayat packing per batch.</p>
        </div>
        <a href="{{ route('supervisor.report', request()->query()) }}" class="btn btn-outline-primary">
            <i class="bi bi-download me-1"></i> Unduh laporan CSV
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Total batch</div>
                    <div class="fs-4 fw-bold text-nipro">{{ number_format($summary['batch_count'], 0, ',', '.') }}</div>
                    <div class="small text-muted">
                        {{ $hasProductionDateFilter ? 'Sesuai rentang tanggal produksi' : 'Seluruh data produksi' }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Hasil OK</div>
                    <div class="fs-4 fw-bold text-success">{{ number_format($summary['qty_pass'], 0, ',', '.') }}</div>
                    <div class="small text-muted">
                        {{ $hasProductionDateFilter ? 'Sesuai rentang tanggal produksi' : 'Pcs tercatat dari Operator 1' }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Hasil NG</div>
                    <div class="fs-4 fw-bold text-danger">{{ number_format($summary['qty_ng'], 0, ',', '.') }}</div>
                    <div class="small text-muted">
                        {{ $hasProductionDateFilter ? 'Sesuai rentang tanggal produksi' : 'Pcs reject tercatat' }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Box tercatat</div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($summary['box_count'], 0, ',', '.') }}</div>
                    <div class="small text-muted">
                        {{ $hasProductionDateFilter ? 'Dari batch dalam rentang produksi' : 'Seluruh data packing' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <section class="card border-0 shadow-sm h-100" aria-labelledby="production-chart-heading">
                <div class="card-header bg-white py-3">
                    <h5 id="production-chart-heading" class="fw-bold text-nipro mb-0">
                        Total Hasil Produksi OK per Produk
                    </h5>
                </div>
                <div class="card-body">
                    <div class="monitoring-chart" style="height: 220px; position: relative;">
                        <canvas id="production-chart" role="img"
                                aria-label="Grafik total hasil produksi OK berdasarkan produk; arahkan untuk melihat hasil NG"></canvas>
                    </div>
                </div>
            </section>
        </div>
        <div class="col-lg-5">
            <section class="card border-0 shadow-sm h-100" aria-labelledby="ng-chart-heading">
                <div class="card-header bg-white py-3">
                    <h5 id="ng-chart-heading" class="fw-bold text-nipro mb-0">Proporsi Jenis NG Terbanyak</h5>
                </div>
                <div class="card-body d-flex align-items-center">
                    @if (count($chartData['ng']['labels']) > 0)
                        <div class="ng-chart-layout d-flex align-items-center gap-3 w-100">
                            <div class="ng-chart-visual">
                                <canvas id="ng-chart" role="img" aria-label="Grafik proporsi jumlah NG berdasarkan jenis"></canvas>
                            </div>
                            <ul id="ng-chart-legend"
                                class="ng-chart-legend list-unstyled flex-grow-1 mb-0"
                                aria-label="Rincian jenis NG"></ul>
                        </div>
                    @else
                        <p class="text-muted text-center mb-0" role="status">Belum ada data NG tercatat</p>
                    @endif
                </div>
            </section>
        </div>
    </div>

    <section class="card border-0 shadow-sm mb-4" aria-labelledby="traceability-heading">
        <div class="card-header bg-white py-3">
            <h5 id="traceability-heading" class="fw-bold text-nipro mb-0">Penelusuran batch</h5>
        </div>
        <div class="card-body border-bottom">
            <form action="{{ route('supervisor.dashboard') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-lg-4">
                    <label for="q" class="form-label small fw-semibold">Batch, produk, operator, atau ID box</label>
                    <input type="search" name="q" id="q" class="form-control"
                           value="{{ $filters['q'] ?? '' }}" placeholder="Masukkan kata kunci">
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="from" class="form-label small fw-semibold">Tanggal produksi dari</label>
                    <input type="date" name="from" id="from" class="form-control" value="{{ $filters['from'] ?? '' }}">
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="to" class="form-label small fw-semibold">Tanggal produksi sampai</label>
                    <input type="date" name="to" id="to" class="form-control" value="{{ $filters['to'] ?? '' }}">
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label for="status" class="form-label small fw-semibold">Status box</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Semua status</option>
                        <option value="OK" @selected(($filters['status'] ?? '') === 'OK')>OK</option>
                        <option value="Rework" @selected(($filters['status'] ?? '') === 'Rework')>Rework</option>
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-nipro flex-grow-1">Terapkan</button>
                    <a href="{{ route('supervisor.dashboard') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-secondary">
                    <tr>
                        <th class="ps-3 py-2">Batch / produk</th>
                        <th class="py-2">Tanggal produksi</th>
                        <th class="py-2">Operator (Moulding &amp; Blister)</th>
                        <th class="text-end py-2">OK / NG</th>
                        <th class="text-end pe-3 py-2">Packing</th>
                        <th class="ps-3 py-2">Status box</th>
                        <th class="text-end pe-3 py-2">Detail</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($batches as $batch)
                        @php
                            $packedPcs = (int) ($batch->boxes_sum_total_pcs_box ?? 0);
                            $packingProgress = $batch->qty_pass > 0
                                ? max(0, min(100, (int) round(($packedPcs / $batch->qty_pass) * 100)))
                                : 0;
                        @endphp
                        <tr>
                            <td class="ps-3 py-2">
                                <div class="fw-semibold text-nipro">{{ $batch->no_batch }}</div>
                                <div class="text-muted">{{ $batch->product->nama_produk }}</div>
                            </td>
                            <td class="py-2">{{ \Carbon\Carbon::parse($batch->tanggal_produksi)->format('d/m/Y') }}</td>
                            <td class="py-2">
                                <div class="mb-1">
                                    <span class="badge bg-light text-dark border operator-role-label">Moulding:</span>
                                    <span>{{ ucwords(strtolower($batch->operator_moulding)) }}</span>
                                </div>
                                <div>
                                    <span class="badge bg-light text-dark border operator-role-label">Blister:</span>
                                    <span>{{ ucwords(strtolower($batch->user->name)) }}</span>
                                </div>
                            </td>
                            <td class="text-end py-2">
                                <span class="text-success fw-semibold">{{ number_format($batch->qty_pass, 0, ',', '.') }}</span>
                                <span class="text-muted">/</span>
                                <span class="{{ $batch->qty_ng > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                                    {{ number_format($batch->qty_ng, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="pe-3 py-2">
                                <div class="small fw-semibold">{{ number_format($packedPcs, 0, ',', '.') }} / {{ number_format($batch->qty_pass, 0, ',', '.') }} pcs</div>
                                <div class="progress mt-1" role="progressbar"
                                     aria-label="Progress packing batch {{ $batch->no_batch }}"
                                     aria-valuenow="{{ $packingProgress }}" aria-valuemin="0" aria-valuemax="100"
                                     style="height: 6px;">
                                    <div class="progress-bar {{ $packedPcs >= $batch->qty_pass ? 'bg-success' : 'bg-primary' }}"
                                         style="width: {{ $packingProgress }}%"></div>
                                </div>
                            </td>
                            <td class="ps-3 py-2">
                                <div>{{ number_format($batch->boxes_count, 0, ',', '.') }} box</div>
                                @if ($batch->boxes_count > 0)
                                    @if ($batch->ok_boxes_count > 0)
                                        <span class="badge text-bg-success">{{ number_format($batch->ok_boxes_count, 0, ',', '.') }} OK</span>
                                    @endif
                                    @if ($batch->rework_boxes_count > 0)
                                        <span class="badge text-bg-warning">{{ number_format($batch->rework_boxes_count, 0, ',', '.') }} Rework</span>
                                    @endif
                                @else
                                    <span class="text-muted">Belum dipacking</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 py-2">
                                <a href="{{ route('supervisor.batches.show', $batch) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Lihat trace
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                @if (count(array_filter($filters, fn ($value) => $value !== null && $value !== '')) > 0)
                                    <strong>Tidak ada batch yang cocok dengan filter.</strong>
                                    <div class="mt-1">Ubah kata kunci atau rentang tanggal, lalu coba lagi.</div>
                                @else
                                    <strong>Belum ada data produksi.</strong>
                                    <div class="mt-1">Batch akan muncul setelah Operator 1 mencatat hasil produksi.</div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($batches->hasPages())
            <div class="px-3 py-3 border-top bg-light d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="monitoring-pagination flex-grow-1">
                    {{ $batches->links() }}
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const productionData = @json($chartData['production']);
        const ngData = @json($chartData['ng']);
        const ngColors = ['#dc3545', '#fd7e14', '#ffc107', '#6f42c1', '#20c997', '#6c757d'];

        new Chart(document.getElementById('production-chart'), {
            type: 'bar',
            data: {
                labels: productionData.labels,
                datasets: [
                    {
                        label: 'OK',
                        data: productionData.ok,
                        backgroundColor: '#004397',
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: (value) => value.toLocaleString('id-ID'),
                        },
                    },
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => {
                                const productIndex = context.dataIndex;
                                const ok = productionData.ok[productIndex] ?? 0;
                                const ng = productionData.ng[productIndex] ?? 0;
                                const total = ok + ng;
                                const ngPercentage = total > 0
                                    ? ((ng / total) * 100).toLocaleString('id-ID', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2,
                                    })
                                    : '0,00';

                                return [
                                    `OK: ${ok.toLocaleString('id-ID')} pcs`,
                                    `NG: ${ng.toLocaleString('id-ID')} pcs (${ngPercentage}%)`,
                                ];
                            },
                        },
                    },
                },
            },
        });

        const ngChart = document.getElementById('ng-chart');
        const ngChartLegend = document.getElementById('ng-chart-legend');
        if (ngChart && ngChartLegend) {
            const ngBackgroundColors = ngData.labels.map((_, index) => ngColors[index % ngColors.length]);
            const totalNg = ngData.values.reduce((total, value) => total + value, 0);

            new Chart(ngChart, {
                type: 'doughnut',
                data: {
                    labels: ngData.labels,
                    datasets: [{
                        data: ngData.values,
                        backgroundColor: ngBackgroundColors,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                    },
                },
            });

            ngData.labels.forEach((label, index) => {
                const value = ngData.values[index] ?? 0;
                const percentage = totalNg > 0 ? (value / totalNg) * 100 : 0;
                const item = document.createElement('li');
                const labelGroup = document.createElement('div');
                const swatch = document.createElement('span');
                const labelText = document.createElement('span');
                const valueGroup = document.createElement('div');
                const quantity = document.createElement('div');
                const percent = document.createElement('div');

                item.className = 'ng-chart-legend-item d-flex align-items-center justify-content-between gap-2';
                labelGroup.className = 'ng-chart-legend-label d-flex align-items-start gap-2';
                swatch.className = 'ng-chart-swatch mt-1';
                swatch.style.backgroundColor = ngBackgroundColors[index];
                labelText.textContent = label;
                valueGroup.className = 'small text-end text-nowrap d-flex align-items-center gap-1';
                quantity.className = 'fw-semibold';
                quantity.textContent = `${value.toLocaleString('id-ID')} pcs`;
                percent.className = 'text-muted';
                percent.textContent = `/ ${percentage.toLocaleString('id-ID', { maximumFractionDigits: 1 })}%`;

                labelGroup.append(swatch, labelText);
                valueGroup.append(quantity, percent);
                item.append(labelGroup, valueGroup);
                ngChartLegend.append(item);
            });
        }
    </script>
@endpush