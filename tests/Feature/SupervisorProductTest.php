<?php

namespace Tests\Feature;

use App\Models\BlisterInsert;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupervisorProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_supervisor_can_create_and_update_products(): void
    {
        $supervisor = $this->createUser('supervisor');

        $this->actingAs($supervisor)
            ->post(route('supervisor.products.store'), [
                'nama_produk' => 'AVF Needle 18G',
                'jenis_blister' => 'Blister Single Pack',
            ])
            ->assertRedirect(route('supervisor.products.index'));

        $product = Product::where('nama_produk', 'AVF Needle 18G')->firstOrFail();
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'jenis_blister' => 'Blister Single Pack',
            'target_pcs_per_box' => 50,
        ]);

        $this->get(route('supervisor.products.index'))
            ->assertOk()
            ->assertSee('AVF Needle 18G')
            ->assertSee('Blister Single Pack')
            ->assertDontSee('Jumlah batch')
            ->assertSee('id="createProductModal"', false)
            ->assertSee('id="editProductModal"', false)
            ->assertSee('placeholder="Contoh: AVF Needle 18G"', false)
            ->assertSee('data-bs-target="#editProductModal"', false)
            ->assertSee('bi-box-seam me-1', false)
            ->assertSee('<li class="nav-item me-2">', false)
            ->assertSee('class="nav-link active fw-semibold text-nipro"', false)
            ->assertViewHas(
                'products',
                fn ($products): bool => $products->total() === 1
                    && $products->first()->blister_inserts_count === 0,
            );

        $this->put(route('supervisor.products.update', $product), [
            'nama_produk' => 'AVF Needle 18G Updated',
            'jenis_blister' => 'Blister 2-Pack',
        ])->assertRedirect(route('supervisor.products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'nama_produk' => 'AVF Needle 18G Updated',
            'jenis_blister' => 'Blister 2-Pack',
            'target_pcs_per_box' => 50,
        ]);
    }

    public function test_product_creation_validation_reopens_the_modal_with_previous_input(): void
    {
        $supervisor = $this->createUser('supervisor');

        $this->actingAs($supervisor)
            ->from(route('supervisor.products.index'))
            ->post(route('supervisor.products.store'), [
                'nama_produk' => '',
                'jenis_blister' => 'Blister Example',
                'modal_form' => 'create-product',
            ])
            ->assertRedirect(route('supervisor.products.index'))
            ->assertSessionHasErrors(['nama_produk']);

        $this->get(route('supervisor.products.index'))
            ->assertOk()
            ->assertSee('bootstrap.Modal.getOrCreateInstance(document.getElementById(\'createProductModal\')).show();', false)
            ->assertSee('value="Blister Example"', false);
    }

    public function test_supervisor_cannot_delete_a_product_with_batch_history(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $product = $this->createProduct();
        $this->createBatch($operator, $product);

        $this->actingAs($supervisor)
            ->from(route('supervisor.products.index'))
            ->delete(route('supervisor.products.destroy', $product))
            ->assertRedirect(route('supervisor.products.index'))
            ->assertSessionHasErrors([
                'product' => 'Produk tidak dapat dihapus karena sudah memiliki riwayat batch produksi.',
            ]);

        $this->assertModelExists($product);
        $this->assertDatabaseCount('blister_inserts', 1);
    }

    public function test_supervisor_can_delete_a_product_without_batch_history(): void
    {
        $supervisor = $this->createUser('supervisor');
        $product = $this->createProduct();

        $this->actingAs($supervisor)
            ->delete(route('supervisor.products.destroy', $product))
            ->assertRedirect(route('supervisor.products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_master_is_forbidden_to_non_supervisors(): void
    {
        $operator = $this->createUser('operator_1');

        $this->actingAs($operator)
            ->get(route('supervisor.products.index'))
            ->assertForbidden();
    }

    private function createUser(string $role): User
    {
        return User::unguarded(fn (): User => User::create([
            'name' => 'User '.$role,
            'username' => $role,
            'email' => $role.'@example.com',
            'password' => 'password123',
            'role' => $role,
        ]));
    }

    private function createProduct(): Product
    {
        return Product::create([
            'nama_produk' => 'AVF Needle 16G',
            'jenis_blister' => 'Blister Single Pack',
            'target_pcs_per_box' => 50,
        ]);
    }

    private function createBatch(User $operator, Product $product): BlisterInsert
    {
        return BlisterInsert::create([
            'user_id' => $operator->id,
            'product_id' => $product->id,
            'no_batch' => 'BATCH-DELETE-PRODUCT',
            'tanggal_produksi' => '2026-12-15',
            'operator_moulding' => 'Operator Moulding',
            'qty_pass' => 100,
            'qty_ng' => 0,
        ]);
    }
}
