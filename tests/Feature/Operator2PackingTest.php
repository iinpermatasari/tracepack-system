<?php

namespace Tests\Feature;

use App\Models\BlisterInsert;
use App\Models\Box;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Operator2PackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_lists_batches_with_remaining_pcs_only(): void
    {
        $operator = $this->createUser('operator_2');
        $availableBatch = $this->createBatch($operator, 'BATCH-AVAILABLE', 100);
        $completedBatch = $this->createBatch($operator, 'BATCH-COMPLETED', 50);
        $this->createBox($operator, $completedBatch, 50);

        $response = $this->actingAs($operator)
            ->get(route('operator2.dashboard'))
            ->assertOk();

        $response->assertSee('BATCH-AVAILABLE')
            ->assertSee('BATCH-COMPLETED')
            ->assertViewHas(
                'batchTersedia',
                fn ($batches): bool => $batches->modelKeys() === [$availableBatch->id],
            );
    }

    public function test_operator_can_create_a_box_and_open_its_printable_label(): void
    {
        $operator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-26A', 75);

        $response = $this->actingAs($operator)->post(route('operator2.boxes.store'), [
            'blister_insert_id' => $batch->id,
            'tanggal_packing' => '2026-12-15',
            'total_pcs_box' => 35,
            'status_box' => 'OK',
        ]);

        $box = Box::firstOrFail();
        $response->assertRedirect(route('operator2.boxes.label', $box));

        $this->assertDatabaseHas('boxes', [
            'id' => $box->id,
            'blister_insert_id' => $batch->id,
            'user_id' => $operator->id,
            'total_pcs_box' => 35,
            'status_box' => 'OK',
        ]);
        $this->assertSame('2026-12-15', $box->fresh()->tanggal_packing->toDateString());

        $this->get(route('operator2.boxes.label', $box))
            ->assertOk()
            ->assertSee('AVF Needle 16G')
            ->assertSee('LOT-26A')
            ->assertSee('15/12/2026')
            ->assertSee('35')
            ->assertSee('Operator 2');
    }

    public function test_box_quantity_cannot_exceed_product_box_capacity(): void
    {
        $operator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-26B', 100);

        $this->actingAs($operator)
            ->from(route('operator2.dashboard'))
            ->post(route('operator2.boxes.store'), [
                'blister_insert_id' => $batch->id,
                'tanggal_packing' => '2026-12-15',
                'total_pcs_box' => 51,
                'status_box' => 'OK',
            ])
            ->assertRedirect(route('operator2.dashboard'))
            ->assertSessionHasErrors([
                'total_pcs_box' => 'Jumlah pcs melebihi sisa batch atau kapasitas maksimum produk per box.',
            ]);

        $this->assertDatabaseCount('boxes', 0);
    }

    public function test_box_quantity_cannot_exceed_batch_pcs_remaining(): void
    {
        $operator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-26C', 75);
        $this->createBox($operator, $batch, 50);

        $this->actingAs($operator)
            ->from(route('operator2.dashboard'))
            ->post(route('operator2.boxes.store'), [
                'blister_insert_id' => $batch->id,
                'tanggal_packing' => '2026-12-15',
                'total_pcs_box' => 26,
                'status_box' => 'OK',
            ])
            ->assertRedirect(route('operator2.dashboard'))
            ->assertSessionHasErrors([
                'total_pcs_box' => 'Jumlah pcs melebihi sisa batch atau kapasitas maksimum produk per box.',
            ]);

        $this->assertDatabaseCount('boxes', 1);
    }

    public function test_operator_without_packing_role_is_forbidden_from_packing(): void
    {
        $operator = $this->createUser('operator_1');

        $this->actingAs($operator)
            ->get(route('operator2.dashboard'))
            ->assertForbidden();
    }

    private function createUser(string $role): User
    {
        return User::unguarded(fn (): User => User::create([
            'name' => $role === 'operator_2' ? 'Operator 2' : 'Operator 1',
            'username' => $role,
            'email' => $role.'@example.com',
            'password' => 'password123',
            'role' => $role,
        ]));
    }

    private function createBatch(User $operator, string $batchNumber, int $quantity): BlisterInsert
    {
        $product = Product::create([
            'nama_produk' => 'AVF Needle 16G',
            'jenis_blister' => 'Blister Single Pack',
            'target_pcs_per_box' => 50,
        ]);

        return BlisterInsert::create([
            'user_id' => $operator->id,
            'product_id' => $product->id,
            'no_batch' => $batchNumber,
            'tanggal_produksi' => '2026-12-15',
            'operator_moulding' => 'Operator 1',
            'qty_pass' => $quantity,
            'qty_ng' => 0,
        ]);
    }

    private function createBox(User $operator, BlisterInsert $batch, int $quantity): Box
    {
        return Box::create([
            'blister_insert_id' => $batch->id,
            'user_id' => $operator->id,
            'tanggal_packing' => '2026-12-15',
            'total_pcs_box' => $quantity,
            'status_box' => 'OK',
        ]);
    }
}
