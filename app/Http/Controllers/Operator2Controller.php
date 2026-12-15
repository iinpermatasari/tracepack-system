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
            ->take(10)
            ->get();

        return view('dashboard.operator2', compact('batchTersedia', 'riwayatBox'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'blister_insert_id' => ['required', 'exists:blister_inserts,id'],
            'tanggal_packing' => ['required', 'date'],
            'total_pcs_box' => ['required', 'integer', 'min:1'],
            'status_box' => ['required', Rule::in(['OK', 'Rework'])],
        ]);

        $box = DB::transaction(function () use ($validated): Box {
            $blister = BlisterInsert::with('product')
                ->lockForUpdate()
                ->findOrFail($validated['blister_insert_id']);

            $pcsSudahDipacking = $blister->boxes()->sum('total_pcs_box');
            $pcsTersisa = $blister->qty_pass - $pcsSudahDipacking;
            $kapasitasBox = min($pcsTersisa, $blister->product->target_pcs_per_box);

            if ($validated['total_pcs_box'] > $kapasitasBox) {
                throw ValidationException::withMessages([
                    'total_pcs_box' => 'Jumlah pcs melebihi sisa batch atau kapasitas maksimum produk per box.',
                ]);
            }

            return Box::create([
                'blister_insert_id' => $blister->id,
                'user_id' => Auth::id(),
                'tanggal_packing' => $validated['tanggal_packing'],
                'total_pcs_box' => $validated['total_pcs_box'],
                'status_box' => $validated['status_box'],
            ]);
        });

        return redirect()
            ->route('operator2.boxes.label', $box)
            ->with('success', 'Data box berhasil disimpan. Label siap dicetak.');
    }

    public function label(Box $box): View
    {
        $box->load(['blisterInsert.product', 'user']);

        return view('dashboard.operator2-label', compact('box'));
    }
}
