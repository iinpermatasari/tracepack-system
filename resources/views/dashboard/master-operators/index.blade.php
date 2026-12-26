@extends('layouts.app')

@section('title', 'Master Pengguna')

@section('nav-menu')
    @include('dashboard.partials.supervisor-nav')
@endsection

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-3">
        <div>
            <h4 class="fw-bold text-nipro mb-1">Master Pengguna</h4>
            <p class="text-muted mb-0">Kelola akun Supervisor, Operator 1, dan Operator 2.</p>
        </div>
        <button type="button" class="btn btn-nipro" data-bs-toggle="modal" data-bs-target="#createOperatorModal">
            <i class="bi bi-person-plus me-1"></i> Tambah Pengguna
        </button>
    </div>

    <section class="card border-0 shadow-sm" aria-labelledby="operators-heading">
        <div class="card-header bg-white py-3">
            <h5 id="operators-heading" class="fw-bold text-nipro mb-0">Daftar pengguna</h5>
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
                            <td>
                                <span class="badge {{ $operator->role === 'supervisor' ? 'bg-nipro' : 'bg-secondary' }}">
                                    {{ match ($operator->role) {
                                        'supervisor' => 'Supervisor',
                                        'operator_1' => 'Operator 1',
                                        'operator_2' => 'Operator 2',
                                    } }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editOperatorModal"
                                            data-edit-operator
                                            data-operator-id="{{ $operator->id }}"
                                            data-operator-name="{{ $operator->name }}"
                                            data-operator-username="{{ $operator->username }}"
                                            data-operator-email="{{ $operator->email }}"
                                            data-operator-role="{{ $operator->role }}"
                                            data-update-url="{{ route('supervisor.operators.update', $operator) }}">
                                        Edit
                                    </button>
                                    @if ((int) $operator->id === (int) Auth::id())
                                        <span class="badge bg-light text-muted border">Akun aktif</span>
                                    @else
                                        <form action="{{ route('supervisor.operators.destroy', $operator) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <strong>Belum ada akun pengguna.</strong>
                                <div class="mt-1">Tambahkan akun pengguna untuk mengakses TracePack.</div>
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

    <div class="modal fade" id="createOperatorModal" tabindex="-1" aria-labelledby="createOperatorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <form action="{{ route('supervisor.operators.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="modal_form" value="create-operator">
                    <div class="modal-header border-bottom bg-white">
                        <h5 class="modal-title fw-bold text-nipro" id="createOperatorModalLabel">Tambah Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="createOperatorName" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   id="createOperatorName"
                                   class="form-control @if (old('modal_form') === 'create-operator' && $errors->has('name')) is-invalid @endif"
                                   value="{{ old('modal_form') === 'create-operator' ? old('name') : '' }}"
                                   placeholder="Contoh: Andi Saputra"
                                   maxlength="255"
                                   required>
                            @if (old('modal_form') === 'create-operator')
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="createOperatorUsername" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="username"
                                       id="createOperatorUsername"
                                       class="form-control @if (old('modal_form') === 'create-operator' && $errors->has('username')) is-invalid @endif"
                                       value="{{ old('modal_form') === 'create-operator' ? old('username') : '' }}"
                                       placeholder="Contoh: andi.saputra"
                                       maxlength="255"
                                       required>
                                @if (old('modal_form') === 'create-operator')
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="createOperatorEmail" class="form-label fw-semibold">Email <span class="text-muted">(opsional)</span></label>
                                <input type="email"
                                       name="email"
                                       id="createOperatorEmail"
                                       class="form-control @if (old('modal_form') === 'create-operator' && $errors->has('email')) is-invalid @endif"
                                       value="{{ old('modal_form') === 'create-operator' ? old('email') : '' }}"
                                       placeholder="Contoh: andi@example.com"
                                       maxlength="255">
                                @if (old('modal_form') === 'create-operator')
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                        </div>
                        <div class="row g-3 mt-0">
                            <div class="col-md-6">
                                <label for="createOperatorRole" class="form-label fw-semibold">Role pengguna <span class="text-danger">*</span></label>
                                <select name="role" id="createOperatorRole" class="form-select @if (old('modal_form') === 'create-operator' && $errors->has('role')) is-invalid @endif" required>
                                    <option value="" disabled @selected(old('modal_form') !== 'create-operator' || old('role') === null)>Pilih role pengguna</option>
                                    <option value="operator_1" @selected(old('modal_form') === 'create-operator' && old('role') === 'operator_1')>Operator 1</option>
                                    <option value="operator_2" @selected(old('modal_form') === 'create-operator' && old('role') === 'operator_2')>Operator 2</option>
                                    <option value="supervisor" @selected(old('modal_form') === 'create-operator' && old('role') === 'supervisor')>Supervisor</option>
                                </select>
                                @if (old('modal_form') === 'create-operator')
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="createOperatorPassword" class="form-label fw-semibold">Kata sandi <span class="text-danger">*</span></label>
                                <div class="input-group has-validation">
                                    <input type="password"
                                           name="password"
                                           id="createOperatorPassword"
                                           class="form-control @if (old('modal_form') === 'create-operator' && $errors->has('password')) is-invalid @endif"
                                           placeholder="Minimal 8 karakter"
                                           minlength="8"
                                           autocomplete="new-password"
                                           required>
                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            data-toggle-password="createOperatorPassword"
                                            aria-label="Tampilkan kata sandi"
                                            aria-pressed="false">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>
                                    @if (old('modal_form') === 'create-operator')
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-nipro">Simpan Pengguna</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editOperatorModal" tabindex="-1" aria-labelledby="editOperatorModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4">
                <form id="editOperatorForm"
                      action="{{ old('modal_form') === 'edit-operator' && old('operator_id') ? route('supervisor.operators.update', old('operator_id')) : route('supervisor.operators.index') }}"
                      method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="modal_form" value="edit-operator">
                    <input type="hidden" name="operator_id" id="editOperatorId" value="{{ old('modal_form') === 'edit-operator' ? old('operator_id') : '' }}">
                    <div class="modal-header border-bottom bg-white">
                        <h5 class="modal-title fw-bold text-nipro" id="editOperatorModalLabel">Edit Pengguna</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editOperatorName" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   id="editOperatorName"
                                   class="form-control @if (old('modal_form') === 'edit-operator' && $errors->has('name')) is-invalid @endif"
                                   value="{{ old('modal_form') === 'edit-operator' ? old('name') : '' }}"
                                   placeholder="Contoh: Andi Saputra"
                                   maxlength="255"
                                   required>
                            @if (old('modal_form') === 'edit-operator')
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="editOperatorUsername" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                                <input type="text"
                                       name="username"
                                       id="editOperatorUsername"
                                       class="form-control @if (old('modal_form') === 'edit-operator' && $errors->has('username')) is-invalid @endif"
                                       value="{{ old('modal_form') === 'edit-operator' ? old('username') : '' }}"
                                       placeholder="Contoh: andi.saputra"
                                       maxlength="255"
                                       required>
                                @if (old('modal_form') === 'edit-operator')
                                    @error('username')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="editOperatorEmail" class="form-label fw-semibold">Email <span class="text-muted">(opsional)</span></label>
                                <input type="email"
                                       name="email"
                                       id="editOperatorEmail"
                                       class="form-control @if (old('modal_form') === 'edit-operator' && $errors->has('email')) is-invalid @endif"
                                       value="{{ old('modal_form') === 'edit-operator' ? old('email') : '' }}"
                                       placeholder="Contoh: andi@example.com"
                                       maxlength="255">
                                @if (old('modal_form') === 'edit-operator')
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                        </div>
                        <div class="row g-3 mt-0">
                            <div class="col-md-6">
                                <label for="editOperatorRole" class="form-label fw-semibold">Role pengguna <span class="text-danger">*</span></label>
                                <select name="role" id="editOperatorRole" class="form-select @if (old('modal_form') === 'edit-operator' && $errors->has('role')) is-invalid @endif" required>
                                    <option value="operator_1" @selected(old('modal_form') === 'edit-operator' && old('role') === 'operator_1')>Operator 1</option>
                                    <option value="operator_2" @selected(old('modal_form') === 'edit-operator' && old('role') === 'operator_2')>Operator 2</option>
                                    <option value="supervisor" @selected(old('modal_form') === 'edit-operator' && old('role') === 'supervisor')>Supervisor</option>
                                </select>
                                @if (old('modal_form') === 'edit-operator')
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="editOperatorPassword" class="form-label fw-semibold">Kata sandi <span class="text-muted">(opsional)</span></label>
                                <div class="input-group has-validation">
                                    <input type="password"
                                           name="password"
                                           id="editOperatorPassword"
                                           class="form-control @if (old('modal_form') === 'edit-operator' && $errors->has('password')) is-invalid @endif"
                                           placeholder="Kosongkan jika tidak ingin mengganti"
                                           minlength="8"
                                           autocomplete="new-password">
                                    <button type="button"
                                            class="btn btn-outline-secondary"
                                            data-toggle-password="editOperatorPassword"
                                            aria-label="Tampilkan kata sandi"
                                            aria-pressed="false">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>
                                    @if (old('modal_form') === 'edit-operator')
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                            </div>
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
        const editOperatorModal = document.getElementById('editOperatorModal');
        const editOperatorForm = document.getElementById('editOperatorForm');

        document.querySelectorAll('[data-edit-operator]').forEach((button) => {
            button.addEventListener('click', () => {
                editOperatorForm.action = button.dataset.updateUrl;
                document.getElementById('editOperatorId').value = button.dataset.operatorId;
                document.getElementById('editOperatorName').value = button.dataset.operatorName;
                document.getElementById('editOperatorUsername').value = button.dataset.operatorUsername;
                document.getElementById('editOperatorEmail').value = button.dataset.operatorEmail;
                document.getElementById('editOperatorRole').value = button.dataset.operatorRole;
                document.getElementById('editOperatorPassword').value = '';
            });
        });

        document.querySelectorAll('[data-toggle-password]').forEach((button) => {
            const passwordInput = document.getElementById(button.dataset.togglePassword);
            const eyeIcon = button.querySelector('i');

            button.addEventListener('click', () => {
                const isVisible = passwordInput.type === 'password';

                passwordInput.type = isVisible ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(isVisible));
                button.setAttribute('aria-label', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                eyeIcon.classList.toggle('bi-eye', !isVisible);
                eyeIcon.classList.toggle('bi-eye-slash', isVisible);
            });

            button.closest('.modal').addEventListener('hidden.bs.modal', () => {
                passwordInput.type = 'password';
                button.setAttribute('aria-pressed', 'false');
                button.setAttribute('aria-label', 'Tampilkan kata sandi');
                eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
            });
        });

        @if (old('modal_form') === 'edit-operator')
            bootstrap.Modal.getOrCreateInstance(editOperatorModal).show();
        @elseif (old('modal_form') === 'create-operator')
            bootstrap.Modal.getOrCreateInstance(document.getElementById('createOperatorModal')).show();
        @endif
    </script>
@endpush
