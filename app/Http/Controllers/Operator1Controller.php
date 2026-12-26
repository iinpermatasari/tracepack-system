<?php

namespace App\Http\Controllers;

use App\Models\BlisterInsert;
use App\Models\NgDetail;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class Operator1Controller extends Controller
{
    private const JENIS_NG = [
        'Benda Asing / Kotor',
        'Komponen Tidak Lengkap',
        'Produk Cacat / Patah / Bengkok',
        'Dimensi Tidak Sesuai / Burry',
        'Lainnya',
    ];

    public function index(): View
    {
        $products = Product::orderBy('nama_produk')->get();

        $riwayatBlister = BlisterInsert::with(['product', 'user', 'ngDetails'])
            ->where('user_id', Auth::id())
            ->orderByDesc('tanggal_produksi')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        return view('dashboard.operator1', compact('products', 'riwayatBlister'));
    }

    public function store(Request $request): RedirectResponse
    {
        $jenisNg = $request->input('jenis_ng');
        $qtyNg = $request->input('qty_ng');
        $jenisNgRules = ['nullable', 'string', Rule::in(self::JENIS_NG)];
        $qtyNgRules = ['nullable', 'integer', 'min:0'];

        if (is_numeric($qtyNg) && (float) $qtyNg > 0) {
            $jenisNgRules[] = 'required';
        }

        if (is_string($jenisNg) && trim($jenisNg) !== '') {
            $qtyNgRules = ['required', 'integer', 'min:1'];
        }

        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'no_batch' => ['required', 'string', 'max:50', 'unique:blister_inserts,no_batch'],
            'tanggal_produksi' => ['required', 'date'],
            'operator_moulding' => ['required', 'string', 'max:255'],
            'qty_pass' => ['required', 'integer', 'min:1'],
            'jenis_ng' => $jenisNgRules,
            'qty_ng' => $qtyNgRules,
        ]);

        DB::transaction(function () use ($validated): void {
            $blister = BlisterInsert::create([
                'user_id' => Auth::id(),
                'product_id' => $validated['product_id'],
                'no_batch' => strtoupper($validated['no_batch']),
                'tanggal_produksi' => $validated['tanggal_produksi'],
                'operator_moulding' => $validated['operator_moulding'],
                'qty_pass' => $validated['qty_pass'],
                'qty_ng' => $validated['qty_ng'] ?? 0,
            ]);

            if (($validated['qty_ng'] ?? 0) > 0) {
                NgDetail::create([
                    'blister_insert_id' => $blister->id,
                    'jenis_ng' => $validated['jenis_ng'],
                    'jumlah_ng' => $validated['qty_ng'],
                ]);
            }
        });

        return redirect()
            ->route('operator1.dashboard')
            ->with('success', 'Data produksi blister berhasil disimpan!');
    }
}
