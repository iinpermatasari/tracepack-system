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
            ->paginate(10)
            ->withQueryString();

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

        $summaryBatches = BlisterInsert::query();
        $this->applyProductionDateFilters($summaryBatches, $filters);

        $summary = [
            'batch_count' => $summaryBatches->count(),
            'qty_pass' => (int) $productionStats->sum(
                fn (BlisterInsert $stat): int => (int) $stat->total_ok,
            ),
            'qty_ng' => (int) $productionStats->sum(
                fn (BlisterInsert $stat): int => (int) $stat->total_ng,
            ),
            'box_count' => Box::query()
                ->whereHas(
                    'blisterInsert',
                    fn (Builder $batchQuery): Builder => $this->applyProductionDateFilters($batchQuery, $filters),
                )
                ->count(),
        ];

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
        $boxStatusCounts = $batch->boxes->countBy('status_box');

        return view('dashboard.supervisor-batch', [
            'batch' => $batch,
            'packedPcs' => $packedPcs,
            'remainingPcs' => max(0, $batch->qty_pass - $packedPcs),
            'okBoxCount' => $boxStatusCounts->get('OK', 0),
            'reworkBoxCount' => $boxStatusCounts->get('Rework', 0),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);

        if ($request->boolean('detail')) {
            $batchNumber = trim($filters['q'] ?? '');
            $batch = BlisterInsert::query()
                ->where('no_batch', $batchNumber)
                ->firstOrFail();

            return $this->exportBatchCsv($batch);
        }

        return $this->exportBatchRecapCsv($filters);
    }

    /**
     * @param  array{q?: string|null, from?: string|null, to?: string|null, status?: string|null}  $filters
     */
    private function exportBatchRecapCsv(array $filters): StreamedResponse
    {
        $batches = $this->filteredBatches($filters)
            ->with(['product:id,nama_produk', 'user:id,name'])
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
            ->lazyById(200);

        return $this->streamCsv(function (mixed $output) use ($batches): void {
            $this->writeCsvRow($output, [
                'Batch',
                'Produk',
                'Tanggal Produksi',
                'Operator Moulding',
                'Operator Blister',
                'Qty OK',
                'Qty NG',
                'Total Box',
                'Total Pcs Packed',
                'Sisa Pcs',
                'Box OK',
                'Box Rework',
            ]);

            foreach ($batches as $batch) {
                $packedPcs = (int) ($batch->boxes_sum_total_pcs_box ?? 0);

                $this->writeCsvRow($output, [
                    $batch->no_batch,
                    $batch->product->nama_produk,
                    $batch->tanggal_produksi,
                    ucwords(strtolower($batch->operator_moulding)),
                    ucwords(strtolower($batch->user->name)),
                    $batch->qty_pass,
                    $batch->qty_ng,
                    $batch->boxes_count,
                    $packedPcs,
                    max(0, (int) $batch->qty_pass - $packedPcs),
                    $batch->ok_boxes_count,
                    $batch->rework_boxes_count,
                ]);
            }
        }, 'tracepack-rekap-semua-batch-'.now()->format('Ymd').'.csv');
    }

    private function exportBatchCsv(BlisterInsert $batch): StreamedResponse
    {
        $batch->load(['product:id,nama_produk', 'user:id,name']);
        $boxes = $batch->boxes()
            ->with('user:id,name')
            ->lazyById(200);
        $filenameBatchNumber = preg_replace('/[^A-Za-z0-9_-]+/', '-', $batch->no_batch) ?? '';
        $filenameBatchNumber = trim($filenameBatchNumber, '-_');

        if ($filenameBatchNumber === '') {
            $filenameBatchNumber = 'batch-'.$batch->getKey();
        }

        return $this->streamCsv(function (mixed $output) use ($batch, $boxes): void {
            $this->writeCsvRow($output, [
                'Batch',
                'Produk',
                'Tanggal Produksi',
                'Operator Moulding',
                'Operator Blister',
                'ID Box',
                'Tanggal Packing',
                'Qty Per Box',
                'Status Box',
                'Operator Packing',
            ]);

            foreach ($boxes as $box) {
                $this->writeCsvRow($output, [
                    $batch->no_batch,
                    $batch->product->nama_produk,
                    $batch->tanggal_produksi,
                    ucwords(strtolower($batch->operator_moulding)),
                    ucwords(strtolower($batch->user->name)),
                    $box->id,
                    $box->tanggal_packing->toDateString(),
                    $box->total_pcs_box,
                    $box->status_box,
                    ucwords(strtolower($box->user->name)),
                ]);
            }
        }, 'tracepack-batch-'.$filenameBatchNumber.'-'.now()->format('Ymd').'.csv');
    }

    /**
     * @param  callable(resource): void  $writeCsv
     */
    private function streamCsv(callable $writeCsv, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($writeCsv): void {
            $output = fopen('php://output', 'wb');

            if ($output === false) {
                throw new \RuntimeException('Tidak dapat membuka aliran laporan.');
            }

            try {
                $writeCsv($output);
            } finally {
                fclose($output);
            }
        }, $filename, [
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
