@extends('layouts.app')

@php
    $isEditing = $operator !== null;
@endphp

@section('title', $isEditing ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('nav-menu')
    @include('dashboard.partials.supervisor-nav')
@endsection

@section('content')
    <div class="mb-4">
        <a href="{{ route('supervisor.operators.index') }}" class="small text-nipro text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke master pengguna
        </a>
        <h4 class="fw-bold text-nipro mt-2 mb-1">{{ $isEditing ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h4>
        <p class="text-muted mb-0">Atur identitas, akses, dan kata sandi pengguna.</p>
    </div>

    <section class="card border-0 shadow-sm" aria-labelledby="operator-form-heading">
        <div class="card-header bg-white py-3">
            <h5 id="operator-form-heading" class="fw-bold text-nipro mb-0">Informasi akun</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ $isEditing ? route('supervisor.operators.update', $operator) : route('supervisor.operators.store') }}"
                  method="POST">
                @csrf
                @if ($isEditing)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama</label>
                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control"
                           value="{{ old('name', $operator?->name) }}"
                           placeholder="Contoh: Andi Saputra"
                           maxlength="255"
                           required>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label fw-semibold">Username</label>
                        <input type="text"
                               name="username"
                               id="username"
                               class="form-control"
                               value="{{ old('username', $operator?->username) }}"
                               placeholder="Contoh: andi.saputra"
                               maxlength="255"
                               required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-muted">(opsional)</span></label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control"
                               value="{{ old('email', $operator?->email) }}"
                               placeholder="Contoh: andi@example.com"
                               maxlength="255">
                    </div>
                </div>

                <div class="row g-3 mt-0">
                    <div class="col-md-6">
                        <label for="role" class="form-label fw-semibold">Role pengguna</label>
                        <select name="role" id="role" class="form-select" required>
                            <option value="" disabled @selected(old('role', $operator?->role) === null)>Pilih role pengguna</option>
                            <option value="operator_1" @selected(old('role', $operator?->role) === 'operator_1')>Operator 1</option>
                            <option value="operator_2" @selected(old('role', $operator?->role) === 'operator_2')>Operator 2</option>
                            <option value="supervisor" @selected(old('role', $operator?->role) === 'supervisor')>Supervisor</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">
                            Kata sandi {{ $isEditing ? '(opsional)' : '' }}
                        </label>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="{{ $isEditing ? 'Kosongkan jika tidak ingin mengganti' : 'Minimal 8 karakter' }}"
                               minlength="8"
                               autocomplete="new-password"
                               {{ $isEditing ? '' : 'required' }}>
                        @if ($isEditing)
                            <div class="form-text">Kosongkan jika kata sandi tidak ingin diubah.</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-nipro">
                        {{ $isEditing ? 'Simpan Perubahan' : 'Simpan Pengguna' }}
                    </button>
                    <a href="{{ route('supervisor.operators.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
