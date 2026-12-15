<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Operator1BlisterStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_stores_blister_and_ng_details_with_database_column_names(): void
    {
        $user = User::unguarded(fn (): User => User::create([
            'name' => 'Budi Santoso',
            'username' => 'operator1',
            'email' => 'operator1@example.com',
            'password' => 'password123',
            'role' => 'operator_1',
        ]));
        $product = Product::create([
            'nama_produk' => 'AVF Needle 16G',
            'jenis_blister' => 'Blister Single Pack',
            'target_pcs_per_box' => 50,
        ]);

        $response = $this->actingAs($user)->post(route('operator1.blister.store'), [
            'product_id' => $product->id,
            'no_batch' => '26l15a',
            'tanggal_produksi' => '2026-12-15',
            'qty_pass' => 100,
            'jenis_ng' => 'Seal Bocor / Terbuka',
            'qty_ng' => 3,
        ]);

        $response->assertRedirect(route('operator1.dashboard'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('blister_inserts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'no_batch' => '26L15A',
            'tanggal_produksi' => '2026-12-15',
            'operator_moulding' => 'Budi Santoso',
            'qty_pass' => 100,
            'qty_ng' => 3,
        ]);
        $this->assertDatabaseHas('ng_details', [
            'jenis_ng' => 'Seal Bocor / Terbuka',
            'jumlah_ng' => 3,
        ]);

        $this->get(route('operator1.dashboard'))
            ->assertOk()
            ->assertSee('26L15A')
            ->assertSee('Budi Santoso')
            ->assertSee('100');
    }
}
