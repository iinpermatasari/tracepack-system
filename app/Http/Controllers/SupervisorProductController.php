<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SupervisorProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->withCount('blisterInserts')
            ->orderBy('nama_produk')
            ->paginate(15);

        return view('dashboard.master-products.index', compact('products'));
    }

    public function create(): View
    {
        return view('dashboard.master-products.form', ['product' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'jenis_blister' => ['required', 'string', 'max:255'],
        ]);

        Product::create([
            ...$validated,
            'target_pcs_per_box' => 50,
        ]);

        return redirect()
            ->route('supervisor.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('dashboard.master-products.form', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'jenis_blister' => ['required', 'string', 'max:255'],
        ]);

        $product->update($validated);

        return redirect()
            ->route('supervisor.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        return DB::transaction(function () use ($product): RedirectResponse {
            $lockedProduct = Product::query()
                ->lockForUpdate()
                ->findOrFail($product->getKey());

            if ($lockedProduct->blisterInserts()->exists()) {
                return back()->withErrors([
                    'product' => 'Produk tidak dapat dihapus karena sudah memiliki riwayat batch produksi.',
                ]);
            }

            $lockedProduct->delete();

            return redirect()
                ->route('supervisor.products.index')
                ->with('success', 'Produk berhasil dihapus.');
        });
    }
}
