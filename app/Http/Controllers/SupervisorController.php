<?php

namespace App\Http\Controllers;

use App\Models\BlisterInsert;
use App\Models\Box;
use App\Models\NgDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupervisorController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $batches = $this->filteredBatches($filters)
            ->with([
                'product:id,nama_produk',
                'user:id,name',
            ])
            ->withCount([
                'boxes',
                'boxes as ok_boxes_count' => function (Builder $query): void {
                    $query->where('status_box', 'OK');
                },
                'boxes as rework_boxes_count' => function (Builder $query): void {
                    $query->where('status_box', 'Rework');
                },
            ])
            ->withSum('boxes', 'total_pcs_box')
            ->orderByDesc('tanggal_produksi')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $summary = [
            'batch_count' => BlisterInsert::count(),
            'qty_pass' => BlisterInsert::sum('qty_pass'),
            'box_count' => Box::count(),
        ];

        $productionQuery = BlisterInsert::query()
            ->with('product:id,nama_produk')
            ->select('product_id')
            ->selectRaw('SUM(qty_pass) as total_ok')
            ->selectRaw('SUM(qty_ng) as total_ng');
        $this->applyProductionDateFilters($productionQuery, $filters);

        $productionStats = $productionQuery
            ->groupBy('product_id')
            ->orderBy('product_id')
            ->get();
        $summary['qty_ng'] = (int) $productionStats->sum(
            fn (BlisterInsert $stat): int => (int) $stat->total_ng,
        );

        $ngStats = NgDetail::query()
            ->select('jenis_ng')
            ->selectRaw('SUM(jumlah_ng) as total_jumlah_ng')
            ->when(
                ! empty($filters['from']) || ! empty($filters['to']),
                fn (Builder $query): Builder => $query->whereHas(
                    'blisterInsert',
                    fn (Builder $batchQuery): Builder => $this->applyProductionDateFilters($batchQuery, $filters),
                ),
            )
            ->groupBy('jenis_ng')
            ->orderByDesc('total_jumlah_ng')
            ->orderBy('jenis_ng')
            ->get();

        $ngLabels = $ngStats->pluck('jenis_ng')->all();
        $ngValues = $ngStats->map(fn (NgDetail $stat): int => (int) $stat->total_jumlah_ng)->all();
        $unclassifiedNg = $summary['qty_ng'] - array_sum($ngValues);

        if ($unclassifiedNg > 0) {
            $unclassifiedLabel = 'Lainnya / Tidak Dirinci';
            $unclassifiedIndex = array_search($unclassifiedLabel, $ngLabels, true);

            if ($unclassifiedIndex === false) {
                $ngLabels[] = $unclassifiedLabel;
                $ngValues[] = $unclassifiedNg;
            } else {
                $ngValues[$unclassifiedIndex] += $unclassifiedNg;
            }
        }

        $chartData = [
            'production' => [
                'labels' => $productionStats->map(fn (BlisterInsert $stat): string => $stat->product->nama_produk)->all(),
                'ok' => $productionStats->map(fn (BlisterInsert $stat): int => (int) $stat->total_ok)->all(),
                'ng' => $productionStats->map(fn (BlisterInsert $stat): int => (int) $stat->total_ng)->all(),
            ],
            'ng' => [
                'labels' => $ngLabels,
                'values' => $ngValues,
            ],
        ];

        return view('dashboard.supervisor', compact('batches', 'chartData', 'filters', 'summary'));
    }

    public function show(BlisterInsert $batch): View
    {
        $batch->load(['product', 'user', 'ngDetails', 'boxes.user']);
        $packedPcs = $batch->boxes->sum('total_pcs_box');

        return view('dashboard.supervisor-batch', [
            'batch' => $batch,
            'packedPcs' => $packedPcs,
            'remainingPcs' => max(0, $batch->qty_pass - $packedPcs),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $batches = $this->filteredBatches($filters)
            ->with(['product:id,nama_produk', 'boxes.user:id,name'])
            ->lazyById(200);

        return response()->streamDownload(function () use ($batches): void {
            $output = fopen('php://output', 'wb');

            if ($output === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran laporan.');
            }

            try {
                fputcsv($output, [
                    'Batch',
                    'Produk',
                    'Tanggal produksi',
                    'Operator moulding',
                    'Qty OK',
                    'Qty NG',
                    'ID box',
                    'Tanggal packing',
                    'Qty per box',
                    'Status box',
                    'Operator packing',
                ], ',', '"', '\\');

                foreach ($batches as $batch) {
                    if ($batch->boxes->isEmpty()) {
                        $this->writeCsvRow($output, [
                            $batch->no_batch,
                            $batch->product->nama_produk,
                            $batch->tanggal_produksi,
                            $batch->operator_moulding,
                            $batch->qty_pass,
                            $batch->qty_ng,
                            '',
                            '',
                            '',
                            '',
                            '',
                        ]);

                        continue;
                    }

                    foreach ($batch->boxes as $box) {
                        $this->writeCsvRow($output, [
                            $batch->no_batch,
                            $batch->product->nama_produk,
                            $batch->tanggal_produksi,
                            $batch->operator_moulding,
                            $batch->qty_pass,
                            $batch->qty_ng,
                            $box->id,
                            $box->tanggal_packing->toDateString(),
                            $box->total_pcs_box,
                            $box->status_box,
                            $box->user->name,
                        ]);
                    }
                }
            } finally {
                fclose($output);
            }
        }, 'tracepack-supervisor-'.now()->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{q?: string|null, from?: string|null, to?: string|null, status?: string|null}
     */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', 'in:OK,Rework'],
        ]);
    }

    /**
     * @param  array{q?: string|null, from?: string|null, to?: string|null, status?: string|null}  $filters
     * @return Builder<BlisterInsert>
     */
    private function filteredBatches(array $filters): Builder
    {
        $batches = BlisterInsert::query();
        $search = trim($filters['q'] ?? '');

        if ($search !== '') {
            $batches->where(function (Builder $query) use ($search): void {
                $query->where('no_batch', 'like', "%{$search}%")
                    ->orWhere('operator_moulding', 'like', "%{$search}%")
                    ->orWhereHas('product', function (Builder $productQuery) use ($search): void {
                        $productQuery->where('nama_produk', 'like', "%{$search}%");
                    });

                if (ctype_digit($search)) {
                    $query->orWhereHas('boxes', function (Builder $boxQuery) use ($search): void {
                        $boxQuery->whereKey((int) $search);
                    });
                }
            });
        }

        if (! empty($filters['from'])) {
            $batches->where('tanggal_produksi', '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $batches->where('tanggal_produksi', '<=', $filters['to']);
        }

        if (! empty($filters['status'])) {
            $batches->whereHas('boxes', function (Builder $boxQuery) use ($filters): void {
                $boxQuery->where('status_box', $filters['status']);
            });
        }

        return $batches;
    }

    /**
     * @param  array{q?: string|null, from?: string|null, to?: string|null, status?: string|null}  $filters
     * @return Builder<BlisterInsert>
     */
    private function applyProductionDateFilters(Builder $query, array $filters): Builder
    {
        if (! empty($filters['from'])) {
            $query->where('tanggal_produksi', '>=', $filters['from']);
        }

        if (! empty($filters['to'])) {
            $query->where('tanggal_produksi', '<=', $filters['to']);
        }

        return $query;
    }

    /**
     * @param  resource  $output
     * @param  array<int, string|int|null>  $row
     */
    private function writeCsvRow(mixed $output, array $row): void
    {
        $safeRow = array_map(function (string|int|null $value): string {
            $value = (string) $value;

            return preg_match('/^[\s=+\-@]/u', $value) === 1 ? "'".$value : $value;
        }, $row);

        fputcsv($output, $safeRow, ',', '"', '\\');
    }
}
