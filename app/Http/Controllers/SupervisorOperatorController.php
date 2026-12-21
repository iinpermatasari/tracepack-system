<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SupervisorOperatorController extends Controller
{
    private const ROLES = ['operator_1', 'operator_2'];

    public function index(): View
    {
        $operators = User::query()
            ->whereIn('role', self::ROLES)
            ->orderBy('name')
            ->paginate(15);

        return view('dashboard.master-operators.index', compact('operators'));
    }

    public function create(): View
    {
        return view('dashboard.master-operators.form', ['operator' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(self::ROLES)],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $operator = new User;
        $operator->name = $validated['name'];
        $operator->username = $validated['username'];
        $operator->email = $validated['email'] ?? null;
        $operator->role = $validated['role'];
        $operator->password = Hash::make($validated['password']);
        $operator->save();

        return redirect()
            ->route('supervisor.operators.index')
            ->with('success', 'Akun operator berhasil ditambahkan.');
    }

    public function edit(User $operator): View
    {
        $this->ensureOperator($operator);

        return view('dashboard.master-operators.form', compact('operator'));
    }

    public function update(Request $request, User $operator): RedirectResponse
    {
        $this->ensureOperator($operator);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($operator)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($operator)],
            'role' => ['required', Rule::in(self::ROLES)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $operator->name = $validated['name'];
        $operator->username = $validated['username'];
        if (array_key_exists('email', $validated)) {
            $operator->email = $validated['email'];
        }
        $operator->role = $validated['role'];

        if (! empty($validated['password'])) {
            $operator->password = Hash::make($validated['password']);
        }

        $operator->save();

        return redirect()
            ->route('supervisor.operators.index')
            ->with('success', 'Akun operator berhasil diperbarui.');
    }

    public function destroy(User $operator): RedirectResponse
    {
        abort_if((int) $operator->getKey() === (int) Auth::id(), 403);

        return DB::transaction(function () use ($operator): RedirectResponse {
            $lockedOperator = User::query()
                ->lockForUpdate()
                ->findOrFail($operator->getKey());
            $this->ensureOperator($lockedOperator);

            if ($lockedOperator->blisterInserts()->exists() || $lockedOperator->boxes()->exists()) {
                return back()->withErrors([
                    'operator' => 'Akun tidak dapat dihapus karena masih memiliki riwayat produksi atau packing.',
                ]);
            }

            $lockedOperator->delete();

            return redirect()
                ->route('supervisor.operators.index')
                ->with('success', 'Akun operator berhasil dihapus.');
        });
    }

    private function ensureOperator(User $operator): void
    {
        abort_unless(in_array($operator->role, self::ROLES, true), 404);
    }
}
