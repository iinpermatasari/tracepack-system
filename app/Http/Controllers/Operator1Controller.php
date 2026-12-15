<?php

namespace App\Http\Controllers;

use App\Models\BlisterInsert;
use App\Models\NgDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Operator1Controller extends Controller
{
    // 1. Menampilkan Dashboard Operator 1 beserta form & riwayat input hari ini
    public function index()
    {
        $products = Product::orderBy('nama_produk')->get();

        $riwayatBlister = BlisterInsert::with(['product', 'ngDetails'])
            ->where('user_id', Auth::id())
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.operator1', compact('products', 'riwayatBlister'));
    }

    // 2. Menyimpan data produksi blister & detail NG (jika ada)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id'   => ['required', 'exists:products,id'],
            'batch_number' => ['required', 'string', 'max:50'],
            'shift'        => ['required', 'in:1,2,3'],
            'qty_ok'       => ['required', 'integer', 'min:1'],
            'jenis_ng'     => ['nullable', 'string', 'max:100'],
            'qty_ng'       => ['nullable', 'integer', 'min:0'],
        ]);

        // DB::transaction menjamin data blister dan NG tersimpan bersamaan secara utuh
        DB::transaction(function () use ($validated) {
            $blister = BlisterInsert::create([
                'user_id'      => Auth::id(),
                'product_id'   => $validated['product_id'],
                'batch_number' => strtoupper($validated['batch_number']),
                'shift'        => $validated['shift'],
                'qty_ok'       => $validated['qty_ok'],
                'status'       => 'ready_to_pack',
            ]);

            // Jika operator mengisi jumlah NG lebih dari 0, simpan ke tabel ng_details
            if (!empty($validated['qty_ng']) && $validated['qty_ng'] > 0) {
                NgDetail::create([
                    'blister_insert_id' => $blister->id,
                    'jenis_ng'          => $validated['jenis_ng'] ?: 'NG Umum',
                    'qty_ng'            => $validated['qty_ng'],
                ]);
            }
        });

        return redirect()
            ->route('operator1.dashboard')
            ->with('success', 'Data produksi blister berhasil disimpan!');
    }
}