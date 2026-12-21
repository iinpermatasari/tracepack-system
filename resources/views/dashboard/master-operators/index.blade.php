@extends('layouts.app')

@section('title', 'Master Operator')

@section('nav-menu')
    @include('dashboard.partials.supervisor-nav')
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-nipro mb-1">Master Operator</h4>
            <p class="text-muted mb-0">Kelola akun Operator 1 dan Operator 2.</p>
        </div>
        <a href="{{ route('supervisor.operators.create') }}" class="btn btn-nipro">
            <i class="bi bi-person-plus me-1"></i> Tambah Operator
        </a>
    </div>

    <section class="card border-0 shadow-sm" aria-labelledby="operators-heading">
        <div class="card-header bg-white py-3">
            <h5 id="operators-heading" class="fw-bold text-nipro mb-0">Daftar operator</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-secondary">
                    <tr>
                        <th class="ps-3">Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($operators as $operator)
                        <tr>
                            <td class="ps-3 fw-semibold">{{ $operator->name }}</td>
                            <td>{{ $operator->username }}</td>
                            <td>{{ $operator->email ?: '—' }}</td>
                            <td>{{ $operator->role === 'operator_1' ? 'Operator 1' : 'Operator 2' }}</td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('supervisor.operators.edit', $operator) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Edit
                                    </a>
                                    <form action="{{ route('supervisor.operators.destroy', $operator) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus akun operator ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <strong>Belum ada akun operator.</strong>
                                <div class="mt-1">Tambahkan akun operator untuk mengakses stasiun produksi.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($operators->hasPages())
            <div class="card-footer bg-white">
                {{ $operators->links() }}
            </div>
        @endif
    </section>
@endsection
