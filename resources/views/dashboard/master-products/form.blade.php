@extends('layouts.app')

@php
    $isEditing = $product !== null;
@endphp

@section('title', $isEditing ? 'Edit Produk' : 'Tambah Produk')

@section('nav-menu')
    @include('dashboard.partials.supervisor-nav')
@endsection

@section('content')
    <div class="mb-4">
        <a href="{{ route('supervisor.products.index') }}" class="small text-nipro text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke master produk
        </a>
        <h4 class="fw-bold text-nipro mt-2 mb-1">{{ $isEditing ? 'Edit Produk' : 'Tambah Produk' }}</h4>
        <p class="text-muted mb-0">Lengkapi informasi produk yang digunakan di lini produksi.</p>
    </div>

    <section class="card border-0 shadow-sm" aria-labelledby="product-form-heading">
        <div class="card-header bg-white py-3">
            <h5 id="product-form-heading" class="fw-bold text-nipro mb-0">Informasi produk</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ $isEditing ? route('supervisor.products.update', $product) : route('supervisor.products.store') }}"
                  method="POST">
                @csrf
                @if ($isEditing)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="nama_produk" class="form-label fw-semibold">Nama produk</label>
                    <input type="text"
                           name="nama_produk"
                           id="nama_produk"
                           class="form-control"
                           value="{{ old('nama_produk', $product?->nama_produk) }}"
                           placeholder="Contoh: AVF Needle 18G"
                           maxlength="255"
                           required>
                </div>

                <div class="mb-4">
                    <label for="jenis_blister" class="form-label fw-semibold">Jenis blister</label>
                    <input type="text"
                           name="jenis_blister"
                           id="jenis_blister"
                           class="form-control"
                           value="{{ old('jenis_blister', $product?->jenis_blister) }}"
                           placeholder="Contoh: Blister Single Pack"
                           maxlength="255"
                           required>
                </div>

                @if (! $isEditing)
                    <p class="small text-muted">Kapasitas box untuk produk baru mengikuti standar 50 pcs per box.</p>
                @endif

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-nipro">
                        {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Produk' }}
                    </button>
                    <a href="{{ route('supervisor.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
