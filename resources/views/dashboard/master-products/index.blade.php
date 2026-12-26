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
        <button type="button" class="btn btn-nipro" data-bs-toggle="modal" data-bs-target="#createProductModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Produk
        </button>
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
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $product->nama_produk }}</td>
                            <td>{{ $product->jenis_blister }}</td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-2">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editProductModal"
                                            data-edit-product
                                            data-product-id="{{ $product->id }}"
                                            data-product-name="{{ $product->nama_produk }}"
                                            data-product-blister="{{ $product->jenis_blister }}"
                                            data-update-url="{{ route('supervisor.products.update', $product) }}">
                                        Edit
                                    </button>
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
                            <td colspan="3" class="text-center text-muted py-5">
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

    <div class="modal fade" id="createProductModal" tabindex="-1" aria-labelledby="createProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <form action="{{ route('supervisor.products.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="modal_form" value="create-product">
                    <div class="modal-header border-bottom bg-white">
                        <h5 class="modal-title fw-bold text-nipro" id="createProductModalLabel">Tambah Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="createProductName" class="form-label fw-semibold">Nama produk <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="nama_produk"
                                   id="createProductName"
                                   class="form-control @if (old('modal_form') === 'create-product' && $errors->has('nama_produk')) is-invalid @endif"
                                   value="{{ old('modal_form') === 'create-product' ? old('nama_produk') : '' }}"
                                   placeholder="Contoh: AVF Needle 18G"
                                   maxlength="255"
                                   required>
                            @if (old('modal_form') === 'create-product')
                                @error('nama_produk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                        <div>
                            <label for="createProductBlister" class="form-label fw-semibold">Jenis blister <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="jenis_blister"
                                   id="createProductBlister"
                                   class="form-control @if (old('modal_form') === 'create-product' && $errors->has('jenis_blister')) is-invalid @endif"
                                   value="{{ old('modal_form') === 'create-product' ? old('jenis_blister') : '' }}"
                                   placeholder="Contoh: Blister Single Pack"
                                   maxlength="255"
                                   required>
                            @if (old('modal_form') === 'create-product')
                                @error('jenis_blister')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                        <div class="alert alert-light border small text-muted py-2 px-3 mt-3 mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle text-primary" aria-hidden="true"></i>
                            <span>Kapasitas box untuk produk baru mengikuti standar 50 pcs per box.</span>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-nipro">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editProductModal" tabindex="-1" aria-labelledby="editProductModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <form id="editProductForm"
                      action="{{ old('modal_form') === 'edit-product' && old('product_id') ? route('supervisor.products.update', old('product_id')) : route('supervisor.products.index') }}"
                      method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="modal_form" value="edit-product">
                    <input type="hidden" name="product_id" id="editProductId" value="{{ old('modal_form') === 'edit-product' ? old('product_id') : '' }}">
                    <div class="modal-header border-bottom bg-white">
                        <h5 class="modal-title fw-bold text-nipro" id="editProductModalLabel">Edit Produk</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editProductName" class="form-label fw-semibold">Nama produk <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="nama_produk"
                                   id="editProductName"
                                   class="form-control @if (old('modal_form') === 'edit-product' && $errors->has('nama_produk')) is-invalid @endif"
                                   value="{{ old('modal_form') === 'edit-product' ? old('nama_produk') : '' }}"
                                   placeholder="Contoh: AVF Needle 18G"
                                   maxlength="255"
                                   required>
                            @if (old('modal_form') === 'edit-product')
                                @error('nama_produk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                        <div>
                            <label for="editProductBlister" class="form-label fw-semibold">Jenis blister <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="jenis_blister"
                                   id="editProductBlister"
                                   class="form-control @if (old('modal_form') === 'edit-product' && $errors->has('jenis_blister')) is-invalid @endif"
                                   value="{{ old('modal_form') === 'edit-product' ? old('jenis_blister') : '' }}"
                                   placeholder="Contoh: Blister Single Pack"
                                   maxlength="255"
                                   required>
                            @if (old('modal_form') === 'edit-product')
                                @error('jenis_blister')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-nipro">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const editProductModal = document.getElementById('editProductModal');
        const editProductForm = document.getElementById('editProductForm');

        document.querySelectorAll('[data-edit-product]').forEach((button) => {
            button.addEventListener('click', () => {
                editProductForm.action = button.dataset.updateUrl;
                document.getElementById('editProductId').value = button.dataset.productId;
                document.getElementById('editProductName').value = button.dataset.productName;
                document.getElementById('editProductBlister').value = button.dataset.productBlister;
            });
        });

        @if (old('modal_form') === 'edit-product')
            bootstrap.Modal.getOrCreateInstance(editProductModal).show();
        @elseif (old('modal_form') === 'create-product')
            bootstrap.Modal.getOrCreateInstance(document.getElementById('createProductModal')).show();
        @endif
    </script>
@endpush
