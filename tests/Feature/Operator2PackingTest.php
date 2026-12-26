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
        $availableBatch = $this->createBatch($operator, 'BATCH-AVAILABLE', 3050);
        $completedBatch = $this->createBatch($operator, 'BATCH-COMPLETED', 50);
        $this->createBox($operator, $availableBatch, 50);
        $this->createBox($operator, $availableBatch, 50);
        $this->createBox($operator, $completedBatch, 50);

        $response = $this->actingAs($operator)
            ->get(route('operator2.dashboard'))
            ->assertOk();

        $response->assertSee('BATCH-AVAILABLE')
            ->assertSee('BATCH-COMPLETED')
            ->assertSee('15/12/2026')
            ->assertSee('2.950')
            ->assertSee('max-height: 360px; overflow-y: auto;', false)
            ->assertSee('class="sticky-top bg-white small text-secondary"', false)
            ->assertViewHas(
                'batchTersedia',
                fn ($batches): bool => $batches->modelKeys() === [$availableBatch->id],
            );
    }

    public function test_dashboard_paginates_box_history_and_preserves_query_string(): void
    {
        $operator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'BATCH-PAGINATION', 1000);

        for ($boxNumber = 0; $boxNumber < 11; $boxNumber++) {
            $this->createBox($operator, $batch, 50);
        }

        $this->actingAs($operator)
            ->get(route('operator2.dashboard').'?filter=trace-check')
            ->assertOk()
            ->assertSee('ID Box')
            ->assertSee('Pilih Semua')
            ->assertSee('id="select-all-boxes"', false)
            ->assertSee('id="print-selected"', false)
            ->assertSee('filter=trace-check', false)
            ->assertSee('page=2', false)
            ->assertSee('class="page-link"', false)
            ->assertViewHas(
                'riwayatBox',
                fn ($boxes): bool => $boxes->count() === 10 && $boxes->total() === 11,
            );
    }

    public function test_operator_can_create_a_box_and_open_its_printable_label(): void
    {
        $operator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-26A', 75);

        $response = $this->actingAs($operator)->post(route('operator2.boxes.store'), [
            'blister_insert_id' => $batch->id,
            'tanggal_packing' => '2026-12-15',
            'qty_per_box' => 35,
            'jumlah_box' => 1,
            'status_box' => 'OK',
        ]);

        $box = Box::firstOrFail();
        $response->assertRedirect(route('operator2.boxes.labels.bulk'));

        $this->assertDatabaseHas('boxes', [
            'id' => $box->id,
            'blister_insert_id' => $batch->id,
            'user_id' => $operator->id,
            'total_pcs_box' => 35,
            'status_box' => 'OK',
        ]);
        $this->assertSame('2026-12-15', $box->fresh()->tanggal_packing->toDateString());

        $this->get(route('operator2.boxes.labels.bulk'))
            ->assertOk()
            ->assertSee('AVF Needle 16G')
            ->assertSee('LOT-26A')
            ->assertSee('15/12/2026')
            ->assertSee('35')
            ->assertSee('ID Box: #'.$box->id)
            ->assertSee('OK')
            ->assertSee('Operator 2')
            ->assertSee('Cetak Semua Label')
            ->assertViewHas('boxes', fn ($boxes): bool => $boxes->modelKeys() === [$box->id]);

        $this->get(route('operator2.boxes.label', $box))
            ->assertOk()
            ->assertSee('ID Box: #'.$box->id)
            ->assertSee('OK');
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
                'qty_per_box' => 51,
                'jumlah_box' => 1,
                'status_box' => 'OK',
            ])
            ->assertRedirect(route('operator2.dashboard'))
            ->assertSessionHasErrors([
                'qty_per_box' => 'Jumlah pcs dalam box harus antara 1 dan 50.',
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
                'qty_per_box' => 13,
                'jumlah_box' => 2,
                'status_box' => 'OK',
            ])
            ->assertRedirect(route('operator2.dashboard'))
            ->assertSessionHasErrors([
                'jumlah_box' => 'Total pcs yang dipacking melebihi sisa aktual batch.',
            ]);

        $this->assertDatabaseCount('boxes', 1);
    }

    public function test_operator_can_pack_all_remaining_pcs_into_full_boxes_and_one_partial_box(): void
    {
        $operator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-4940', 4940);

        $response = $this->actingAs($operator)->post(route('operator2.boxes.store'), [
            'blister_insert_id' => $batch->id,
            'tanggal_packing' => '2026-12-15',
            'qty_per_box' => 50,
            'jumlah_box' => 99,
            'pack_semua_sisa' => 1,
            'status_box' => 'Rework',
        ]);

        $response->assertRedirect(route('operator2.boxes.labels.bulk'));
        $this->assertDatabaseCount('boxes', 99);
        $this->assertSame(98, Box::where('blister_insert_id', $batch->id)->where('total_pcs_box', 50)->count());
        $this->assertDatabaseHas('boxes', [
            'blister_insert_id' => $batch->id,
            'total_pcs_box' => 40,
            'status_box' => 'Rework',
        ]);
        $partialBox = Box::where('blister_insert_id', $batch->id)
            ->where('total_pcs_box', 40)
            ->firstOrFail();
        $this->assertSame('2026-12-15', $partialBox->tanggal_packing->toDateString());
        $this->assertSame(4940, (int) Box::where('blister_insert_id', $batch->id)->sum('total_pcs_box'));
        $this->get(route('operator2.boxes.labels.bulk'))
            ->assertOk()
            ->assertViewHas('boxes', fn ($boxes): bool => $boxes->count() === 99);
    }

    public function test_operator_can_pack_all_remaining_pcs_when_the_batch_fits_full_boxes(): void
    {
        $operator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-3750', 3750);

        $this->actingAs($operator)
            ->post(route('operator2.boxes.store'), [
                'blister_insert_id' => $batch->id,
                'tanggal_packing' => '2026-12-15',
                'qty_per_box' => 50,
                'jumlah_box' => 75,
                'pack_semua_sisa' => 1,
                'status_box' => 'OK',
            ])
            ->assertRedirect(route('operator2.boxes.labels.bulk'));

        $this->assertDatabaseCount('boxes', 75);
        $this->assertSame(50, (int) Box::where('blister_insert_id', $batch->id)->min('total_pcs_box'));
        $this->assertSame(3750, (int) Box::where('blister_insert_id', $batch->id)->sum('total_pcs_box'));
    }

    public function test_dashboard_prefills_production_date_and_exposes_batch_remaining(): void
    {
        $operator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-DATE', 75);

        $this->actingAs($operator)
            ->get(route('operator2.dashboard'))
            ->assertOk()
            ->assertSee('data-tanggal-produksi="2026-12-15"', false)
            ->assertSee('data-sisa="75"', false)
            ->assertSee('name="jumlah_box"', false)
            ->assertSee('name="qty_per_box"', false)
            ->assertSee('value="50"', false)
            ->assertSee('max="50"', false)
            ->assertSee('value="2026-12-15"', false);
    }

    public function test_operator_can_reprint_selected_boxes_on_one_bulk_label_page(): void
    {
        $operator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-REPRINT', 100);
        $firstBox = $this->createBox($operator, $batch, 25);
        $secondBox = $this->createBox($operator, $batch, 50, 'Rework');

        $this->actingAs($operator)
            ->get(route('operator2.boxes.labels.bulk').'?'.http_build_query([
                'boxes' => [$firstBox->id, $secondBox->id],
            ]))
            ->assertOk()
            ->assertSee('25 pcs')
            ->assertSee('50 pcs')
            ->assertSee('ID Box: #'.$firstBox->id)
            ->assertSee('ID Box: #'.$secondBox->id)
            ->assertSee('OK')
            ->assertSee('REWORK')
            ->assertViewHas('boxes', fn ($boxes): bool => $boxes->count() === 2);
    }

    public function test_operator_cannot_print_another_operators_box(): void
    {
        $operator = $this->createUser('operator_2');
        $otherOperator = User::unguarded(fn (): User => User::create([
            'name' => 'Operator 2 lainnya',
            'username' => 'operator_2_other',
            'email' => 'operator_2_other@example.com',
            'password' => 'password123',
            'role' => 'operator_2',
        ]));
        $batch = $this->createBatch($otherOperator, 'LOT-OTHER', 50);
        $box = $this->createBox($otherOperator, $batch, 50);

        $this->actingAs($operator)
            ->get(route('operator2.boxes.label', $box))
            ->assertNotFound();

        $this->get(route('operator2.boxes.labels.bulk').'?'.http_build_query([
            'boxes' => [$box->id],
        ]))->assertNotFound();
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

    private function createBox(User $operator, BlisterInsert $batch, int $quantity, string $status = 'OK'): Box
    {
        return Box::create([
            'blister_insert_id' => $batch->id,
            'user_id' => $operator->id,
            'tanggal_packing' => '2026-12-15',
            'total_pcs_box' => $quantity,
            'status_box' => $status,
        ]);
    }
}
