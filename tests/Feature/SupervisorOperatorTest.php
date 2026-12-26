<?php

namespace Tests\Feature;

use App\Models\BlisterInsert;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SupervisorOperatorTest extends TestCase
{
    use RefreshDatabase;

    public function test_supervisor_can_create_and_update_an_operator_without_replacing_a_blank_password(): void
    {
        $supervisor = $this->createUser('supervisor');

        $this->actingAs($supervisor)
            ->post(route('supervisor.operators.store'), [
                'name' => 'Operator Baru',
                'username' => 'operator-baru',
                'email' => 'operator-baru@example.com',
                'role' => 'operator_1',
                'password' => 'password123',
            ])
            ->assertRedirect(route('supervisor.operators.index'));

        $operator = User::where('username', 'operator-baru')->firstOrFail();
        $this->assertDatabaseHas('users', [
            'id' => $operator->id,
            'name' => 'Operator Baru',
            'role' => 'operator_1',
        ]);
        $this->assertSame(true, Hash::check('password123', $operator->password));

        $this->get(route('supervisor.operators.index'))
            ->assertOk()
            ->assertSee('Operator Baru')
            ->assertSee('operator-baru')
            ->assertSee('operator-baru@example.com')
            ->assertSee('Operator 1')
            ->assertSee('Master Pengguna')
            ->assertSee('Tambah Pengguna')
            ->assertSee('id="createOperatorModal"', false)
            ->assertSee('id="editOperatorModal"', false)
            ->assertSee('placeholder="Contoh: Andi Saputra"', false)
            ->assertSee('placeholder="Contoh: andi.saputra"', false)
            ->assertSee('data-bs-target="#editOperatorModal"', false)
            ->assertSee('bi-people me-1', false)
            ->assertSee('<li class="nav-item me-2">', false)
            ->assertSee('class="nav-link active fw-semibold text-nipro"', false)
            ->assertViewHas(
                'operators',
                fn ($operators): bool => $operators->total() === 2
                    && $operators->contains(fn (User $listedUser): bool => $listedUser->id === $operator->id),
            );

        $this->put(route('supervisor.operators.update', $operator), [
            'name' => 'Operator Diperbarui',
            'username' => 'operator-diperbarui',
            'email' => 'operator-diperbarui@example.com',
            'role' => 'operator_2',
            'password' => '',
        ])->assertRedirect(route('supervisor.operators.index'));

        $operator = $operator->fresh();
        $this->assertDatabaseHas('users', [
            'id' => $operator->id,
            'name' => 'Operator Diperbarui',
            'username' => 'operator-diperbarui',
            'email' => 'operator-diperbarui@example.com',
            'role' => 'operator_2',
        ]);
        $this->assertSame(true, Hash::check('password123', $operator->password));

        $this->put(route('supervisor.operators.update', $operator), [
            'name' => 'Operator Diperbarui',
            'username' => 'operator-diperbarui',
            'email' => 'operator-diperbarui@example.com',
            'role' => 'operator_2',
            'password' => 'different-password123',
        ])->assertRedirect(route('supervisor.operators.index'));

        $operator = $operator->fresh();
        $this->assertSame(true, Hash::check('different-password123', $operator->password));
        $this->get(route('supervisor.operators.edit', $operator))->assertOk();
    }

    public function test_supervisor_accounts_can_be_created_and_assigned_to_existing_users(): void
    {
        $supervisor = $this->createUser('supervisor');

        $this->actingAs($supervisor)
            ->post(route('supervisor.operators.store'), [
                'name' => 'Supervisor Shift Malam',
                'username' => 'supervisor-malam',
                'email' => 'supervisor-malam@example.com',
                'role' => 'supervisor',
                'password' => 'password123',
            ])
            ->assertRedirect(route('supervisor.operators.index'));

        $newSupervisor = User::where('username', 'supervisor-malam')->firstOrFail();
        $operator = $this->createUser('operator_1');

        $this->put(route('supervisor.operators.update', $operator), [
            'name' => 'Operator Promosi',
            'username' => 'operator-promosi',
            'email' => 'operator-promosi@example.com',
            'role' => 'supervisor',
            'password' => '',
        ])->assertRedirect(route('supervisor.operators.index'));

        $this->assertDatabaseHas('users', [
            'id' => $operator->id,
            'name' => 'Operator Promosi',
            'role' => 'supervisor',
        ]);

        $this->get(route('supervisor.operators.index'))
            ->assertOk()
            ->assertSee('Master Pengguna')
            ->assertSee('Tambah Pengguna')
            ->assertSee('Supervisor Shift Malam')
            ->assertSee('Operator Promosi')
            ->assertSee('class="badge bg-nipro"', false)
            ->assertSee('<option value="supervisor"', false);

        $this->get(route('supervisor.operators.edit', $newSupervisor))
            ->assertOk()
            ->assertSee('<option value="supervisor" selected', false);
    }

    public function test_operator_creation_rejects_duplicate_credentials(): void
    {
        $supervisor = $this->createUser('supervisor');
        $existingOperator = $this->createUser('operator_1');

        $this->actingAs($supervisor)
            ->from(route('supervisor.operators.create'))
            ->post(route('supervisor.operators.store'), [
                'name' => 'Operator Baru',
                'username' => $existingOperator->username,
                'email' => $existingOperator->email,
                'role' => 'supervisor',
                'password' => 'password123',
            ])
            ->assertRedirect(route('supervisor.operators.create'))
            ->assertSessionHasErrors(['username', 'email']);

        $this->assertDatabaseCount('users', 2);
    }

    public function test_operator_creation_rejects_unsupported_roles(): void
    {
        $supervisor = $this->createUser('supervisor');

        $this->actingAs($supervisor)
            ->from(route('supervisor.operators.index'))
            ->post(route('supervisor.operators.store'), [
                'name' => 'Pengguna Tidak Valid',
                'username' => 'pengguna-tidak-valid',
                'email' => 'pengguna-tidak-valid@example.com',
                'role' => 'manager',
                'password' => 'password123',
            ])
            ->assertRedirect(route('supervisor.operators.index'))
            ->assertSessionHasErrors(['role']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_operator_creation_validation_reopens_the_modal_with_previous_input(): void
    {
        $supervisor = $this->createUser('supervisor');

        $this->actingAs($supervisor)
            ->from(route('supervisor.operators.index'))
            ->post(route('supervisor.operators.store'), [
                'name' => '',
                'username' => 'operator-baru',
                'email' => 'operator-baru@example.com',
                'role' => 'operator_1',
                'password' => 'password123',
                'modal_form' => 'create-operator',
            ])
            ->assertRedirect(route('supervisor.operators.index'))
            ->assertSessionHasErrors(['name']);

        $this->get(route('supervisor.operators.index'))
            ->assertOk()
            ->assertSee('bootstrap.Modal.getOrCreateInstance(document.getElementById(\'createOperatorModal\')).show();', false)
            ->assertSee('value="operator-baru"', false)
            ->assertSee('value="operator-baru@example.com"', false);
    }

    public function test_supervisor_cannot_delete_their_own_account(): void
    {
        $supervisor = $this->createUser('supervisor');

        $this->actingAs($supervisor)
            ->delete(route('supervisor.operators.destroy', $supervisor))
            ->assertForbidden();

        $this->assertModelExists($supervisor);
    }

    public function test_last_supervisor_cannot_change_their_role(): void
    {
        $supervisor = $this->createUser('supervisor');

        $this->actingAs($supervisor)
            ->from(route('supervisor.operators.index'))
            ->put(route('supervisor.operators.update', $supervisor), [
                'name' => $supervisor->name,
                'username' => $supervisor->username,
                'email' => $supervisor->email,
                'role' => 'operator_1',
                'password' => '',
                'modal_form' => 'edit-operator',
                'operator_id' => $supervisor->id,
            ])
            ->assertRedirect(route('supervisor.operators.index'))
            ->assertSessionHasErrors([
                'role' => 'Role supervisor terakhir tidak dapat diubah.',
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $supervisor->id,
            'role' => 'supervisor',
        ]);

        $this->get(route('supervisor.operators.index'))
            ->assertOk()
            ->assertSee('bootstrap.Modal.getOrCreateInstance(editOperatorModal).show();', false);
    }

    public function test_last_supervisor_cannot_be_deleted_from_a_stale_supervisor_session(): void
    {
        $staleSupervisor = $this->createUser('supervisor');
        $lastSupervisor = User::unguarded(fn (): User => User::create([
            'name' => 'Supervisor Pengganti',
            'username' => 'supervisor-pengganti',
            'email' => 'supervisor-pengganti@example.com',
            'password' => 'password123',
            'role' => 'supervisor',
        ]));

        $this->actingAs($staleSupervisor);
        DB::table('users')
            ->where('id', $staleSupervisor->id)
            ->update(['role' => 'operator_1']);

        $this->from(route('supervisor.operators.index'))
            ->delete(route('supervisor.operators.destroy', $lastSupervisor))
            ->assertRedirect(route('supervisor.operators.index'))
            ->assertSessionHasErrors([
                'operator' => 'Akun supervisor terakhir tidak dapat dihapus.',
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $lastSupervisor->id,
            'role' => 'supervisor',
        ]);
    }

    public function test_operator_with_production_history_cannot_be_deleted(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $product = Product::create([
            'nama_produk' => 'AVF Needle 16G',
            'jenis_blister' => 'Blister Single Pack',
            'target_pcs_per_box' => 50,
        ]);
        $this->createBatch($operator, $product);

        $this->actingAs($supervisor)
            ->from(route('supervisor.operators.index'))
            ->delete(route('supervisor.operators.destroy', $operator))
            ->assertRedirect(route('supervisor.operators.index'))
            ->assertSessionHasErrors([
                'operator' => 'Akun tidak dapat dihapus karena masih memiliki riwayat produksi atau packing.',
            ]);

        $this->assertModelExists($operator);
        $this->assertDatabaseCount('blister_inserts', 1);
    }

    public function test_supervisor_can_delete_an_operator_without_history(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');

        $this->actingAs($supervisor)
            ->delete(route('supervisor.operators.destroy', $operator))
            ->assertRedirect(route('supervisor.operators.index'));

        $this->assertDatabaseMissing('users', ['id' => $operator->id]);
    }

    public function test_operator_master_is_forbidden_to_non_supervisors(): void
    {
        $operator = $this->createUser('operator_1');

        $this->actingAs($operator)
            ->get(route('supervisor.operators.index'))
            ->assertForbidden();
    }

    private function createUser(string $role): User
    {
        return User::unguarded(fn (): User => User::create([
            'name' => 'User '.$role,
            'username' => 'user-'.$role,
            'email' => $role.'@example.com',
            'password' => 'password123',
            'role' => $role,
        ]));
    }

    private function createBatch(User $operator, Product $product): BlisterInsert
    {
        return BlisterInsert::create([
            'user_id' => $operator->id,
            'product_id' => $product->id,
            'no_batch' => 'BATCH-DELETE-OPERATOR',
            'tanggal_produksi' => '2026-12-15',
            'operator_moulding' => 'Operator Moulding',
            'qty_pass' => 100,
            'qty_ng' => 0,
        ]);
    }
}
