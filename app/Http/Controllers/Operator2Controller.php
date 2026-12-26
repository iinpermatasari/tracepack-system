<?php

namespace App\Http\Controllers;

use App\Models\BlisterInsert;
use App\Models\Box;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class Operator2Controller extends Controller
{
    public function index(): View
    {
        $batchTersedia = BlisterInsert::query()
            ->with('product')
            ->withSum('boxes', 'total_pcs_box')
            ->whereRaw('qty_pass > COALESCE((SELECT SUM(boxes.total_pcs_box) FROM boxes WHERE boxes.blister_insert_id = blister_inserts.id), 0)')
            ->orderBy('tanggal_produksi')
            ->get();

        $riwayatBox = Box::with(['blisterInsert.product'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.operator2', compact('batchTersedia', 'riwayatBox'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'blister_insert_id' => ['required', 'exists:blister_inserts,id'],
            'tanggal_packing' => ['required', 'date'],
            'qty_per_box' => ['required_unless:pack_semua_sisa,1', 'integer', 'between:1,50'],
            'jumlah_box' => ['required_unless:pack_semua_sisa,1', 'integer', 'min:1'],
            'pack_semua_sisa' => ['sometimes', 'boolean'],
            'status_box' => ['required', Rule::in(['OK', 'Rework'])],
        ], [
            'qty_per_box.between' => 'Jumlah pcs dalam box harus antara 1 dan 50.',
        ]);

        $boxIds = DB::transaction(function () use ($validated, $request): array {
            $blister = BlisterInsert::with('product')
                ->lockForUpdate()
                ->findOrFail($validated['blister_insert_id']);

            $pcsSudahDipacking = $blister->boxes()->sum('total_pcs_box');
            $pcsTersisa = $blister->qty_pass - $pcsSudahDipacking;
            $kapasitasBox = min(50, $blister->product->target_pcs_per_box);
            $packSemuaSisa = $request->boolean('pack_semua_sisa');
            $sisaBoxTerakhir = 0;

            if ($pcsTersisa < 1) {
                throw ValidationException::withMessages([
                    'blister_insert_id' => 'Batch ini sudah tidak memiliki sisa pcs untuk dipacking.',
                ]);
            }

            if ($kapasitasBox < 1) {
                throw ValidationException::withMessages([
                    'blister_insert_id' => 'Kapasitas box untuk produk ini belum valid.',
                ]);
            }

            if ($packSemuaSisa) {
                $jumlahBoxPenuh = intdiv($pcsTersisa, $kapasitasBox);
                $sisaBoxTerakhir = $pcsTersisa % $kapasitasBox;
                $jumlahBox = $jumlahBoxPenuh + ($sisaBoxTerakhir > 0 ? 1 : 0);
            } else {
                $qtyPerBox = $validated['qty_per_box'];
                $jumlahBox = $validated['jumlah_box'];

                if ($qtyPerBox > $kapasitasBox) {
                    throw ValidationException::withMessages([
                        'qty_per_box' => 'Jumlah pcs dalam box melebihi kapasitas maksimum produk.',
                    ]);
                }

                if ($qtyPerBox * $jumlahBox > $pcsTersisa) {
                    throw ValidationException::withMessages([
                        'jumlah_box' => 'Total pcs yang dipacking melebihi sisa aktual batch.',
                    ]);
                }
            }

            $boxIds = [];

            for ($nomorBox = 0; $nomorBox < $jumlahBox; $nomorBox++) {
                $jumlahPcs = $packSemuaSisa && $nomorBox === $jumlahBox - 1 && $sisaBoxTerakhir > 0
                    ? $sisaBoxTerakhir
                    : ($packSemuaSisa ? $kapasitasBox : $validated['qty_per_box']);

                $box = Box::create([
                    'blister_insert_id' => $blister->id,
                    'user_id' => Auth::id(),
                    'tanggal_packing' => $validated['tanggal_packing'],
                    'total_pcs_box' => $jumlahPcs,
                    'status_box' => $validated['status_box'],
                ]);

                $boxIds[] = $box->id;
            }

            return $boxIds;
        });

        return redirect()
            ->route('operator2.boxes.labels.bulk')
            ->with('bulk_box_ids', $boxIds)
            ->with('success', count($boxIds).' box berhasil disimpan. Label siap dicetak.');
    }

    public function label(Box $box): View
    {
        abort_unless($box->user_id === Auth::id(), 404);

        $box->load(['blisterInsert.product', 'user']);

        return view('dashboard.operator2-label', compact('box'));
    }

    public function labelBulk(Request $request): View
    {
        $boxIds = $request->query('boxes', session('bulk_box_ids'));
        $validated = validator([
            'boxes' => $boxIds,
        ], [
            'boxes' => ['required', 'array', 'min:1'],
            'boxes.*' => ['required', 'integer', 'distinct'],
        ])->validate();

        $boxes = Box::with(['blisterInsert.product', 'user'])
            ->whereBelongsTo(Auth::user())
            ->whereKey($validated['boxes'])
            ->orderBy('id')
            ->get();

        abort_unless($boxes->count() === count($validated['boxes']), 404);

        return view('dashboard.operator2-label-bulk', compact('boxes'));
    }
}
