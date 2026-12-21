@extends('layouts.app')

@section('title', 'Master Produk')

@section('nav-menu')
    @include('dashboard.partials.supervisor-nav')
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-nipro mb-1">Master Produk</h4>
            <p class="text-muted mb-0">Kelola produk blister yang digunakan dalam pencatatan produksi.</p>
        </div>
        <a href="{{ route('supervisor.products.create') }}" class="btn btn-nipro">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </a>
    </div>

    <section class="card border-0 shadow-sm" aria-labelledby="products-heading">
        <div class="card-header bg-white py-3">
            <h5 id="products-heading" class="fw-bold text-nipro mb-0">Daftar produk</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-secondary">
                    <tr>
                        <th class="ps-3">Nama produk</th>
                        <th>Jenis blister</th>
                        <th class="text-end">Jumlah batch</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $product->nama_produk }}</td>
                            <td>{{ $product->jenis_blister }}</td>
                            <td class="text-end">{{ number_format($product->blister_inserts_count, 0, ',', '.') }}</td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('supervisor.products.edit', $product) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                    <form action="{{ route('supervisor.products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                <strong>Belum ada produk.</strong>
                                <div class="mt-1">Tambahkan produk agar dapat dipilih saat pencatatan blister.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())
            <div class="card-footer bg-white">
                {{ $products->links() }}
            </div>
        @endif
    </section>
@endsection
