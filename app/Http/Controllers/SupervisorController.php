<?php

namespace App\Http\Controllers;

use App\Models\BlisterInsert;
use App\Models\Box;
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
            'qty_ng' => BlisterInsert::sum('qty_ng'),
            'box_count' => Box::count(),
        ];

        return view('dashboard.supervisor', compact('batches', 'filters', 'summary'));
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
