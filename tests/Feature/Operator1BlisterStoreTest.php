<?php

namespace Tests\Feature;

use App\Models\BlisterInsert;
use App\Models\NgDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class Operator1BlisterStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_displays_indonesian_dates_and_uses_a_native_date_input(): void
    {
        $this->travelTo('2026-12-31 16:00:00');
        $user = User::unguarded(fn (): User => User::create([
            'name' => 'Budi Santoso',
            'username' => 'operator1',
            'email' => 'operator1@example.com',
            'password' => 'password123',
            'role' => 'operator_1',
        ]));

        $response = $this->actingAs($user)
            ->get(route('operator1.dashboard'))
            ->assertOk();

        $response->assertSee('Kamis, 31 Desember 2026')
            ->assertSee('<input type="date"', false)
            ->assertSee('value="2026-12-31"', false);
    }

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
            'operator_moulding' => 'Siti Moulding',
            'qty_pass' => 100,
            'jenis_ng' => 'Produk Cacat / Patah / Bengkok',
            'qty_ng' => 3,
        ]);

        $response->assertRedirect(route('operator1.dashboard'));
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('blister_inserts', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'no_batch' => '26L15A',
            'tanggal_produksi' => '2026-12-15',
            'operator_moulding' => 'Siti Moulding',
            'qty_pass' => 100,
            'qty_ng' => 3,
        ]);
        $this->assertDatabaseHas('ng_details', [
            'jenis_ng' => 'Produk Cacat / Patah / Bengkok',
            'jumlah_ng' => 3,
        ]);

        $this->get(route('operator1.dashboard'))
            ->assertOk()
            ->assertSee('26L15A')
            ->assertSee('Op. Blister: Budi Santoso')
            ->assertSee('Op. Moulding: Siti Moulding')
            ->assertSee('15/12/2026')
            ->assertSee('100')
            ->assertSee('value="">-- Tidak Ada NG --</option>', false)
            ->assertSee('value="Benda Asing / Kotor"', false)
            ->assertSee('value="Komponen Tidak Lengkap"', false)
            ->assertSee('value="Produk Cacat / Patah / Bengkok"', false)
            ->assertSee('value="Dimensi Tidak Sesuai / Burry"', false)
            ->assertSee('value="Lainnya"', false)
            ->assertDontSee('Seal Bocor / Terbuka')
            ->assertDontSee('Blister Penyok / Sobek')
            ->assertDontSee('Cetakan / Printing Buram');
    }

    public function test_dashboard_shows_blister_operator_and_manual_moulding_operator_fields(): void
    {
        $user = User::unguarded(fn (): User => User::create([
            'name' => 'Budi Santoso',
            'username' => 'operator1',
            'email' => 'operator1@example.com',
            'password' => 'password123',
            'role' => 'operator_1',
        ]));

        $html = $this->actingAs($user)
            ->get(route('operator1.dashboard'))
            ->assertOk()
            ->getContent();

        preg_match('/<input\b[^>]*\bid="operator_blister"[^>]*>/i', $html, $operatorBlisterField);
        $this->assertNotEmpty($operatorBlisterField);
        $this->assertStringContainsString('class="form-control bg-light text-muted"', $operatorBlisterField[0]);
        $this->assertStringContainsString('value="Budi Santoso"', $operatorBlisterField[0]);
        $this->assertStringNotContainsString('name=', $operatorBlisterField[0]);
        $this->assertStringNotContainsString('disabled', $operatorBlisterField[0]);
        $this->assertStringContainsString('readonly', $operatorBlisterField[0]);
        $this->assertStringContainsString('Terisi otomatis dari akun Anda.', $html);

        preg_match('/<input\b[^>]*\bid="operator_moulding"[^>]*>/i', $html, $operatorMouldingField);
        $this->assertNotEmpty($operatorMouldingField);
        $this->assertStringContainsString('name="operator_moulding"', $operatorMouldingField[0]);
        $this->assertStringContainsString('value=""', $operatorMouldingField[0]);
        $this->assertStringContainsString('placeholder="Contoh: Andi"', $operatorMouldingField[0]);
        $this->assertStringContainsString('required', $operatorMouldingField[0]);

        preg_match('/<input\b[^>]*\bid="qty_ng"[^>]*>/i', $html, $qtyNgField);
        $this->assertNotEmpty($qtyNgField);
        $this->assertStringContainsString('value="0"', $qtyNgField[0]);
        $this->assertStringContainsString('min="0"', $qtyNgField[0]);
        $this->assertStringContainsString('disabled', $qtyNgField[0]);
    }

    public function test_dashboard_orders_history_by_production_date_and_formats_quantities_for_indonesia(): void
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

        $newerProductionWithOlderId = BlisterInsert::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'no_batch' => 'NEWER-FIRST',
            'tanggal_produksi' => '2026-12-26',
            'operator_moulding' => 'aNDI',
            'qty_pass' => 4100,
            'qty_ng' => 1250,
        ]);
        $newerProductionWithOlderId->forceFill(['created_at' => '2026-12-20 08:00:00'])->save();

        $olderProduction = BlisterInsert::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'no_batch' => 'OLDER-PRODUCTION',
            'tanggal_produksi' => '2026-12-25',
            'operator_moulding' => 'Rizki',
            'qty_pass' => 2950,
            'qty_ng' => 0,
        ]);
        $olderProduction->forceFill(['created_at' => '2026-12-22 08:00:00'])->save();

        $newestProductionWithNewestId = BlisterInsert::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'no_batch' => 'NEWER-LAST',
            'tanggal_produksi' => '2026-12-26',
            'operator_moulding' => 'Dedi',
            'qty_pass' => 1500,
            'qty_ng' => 35,
        ]);
        $newestProductionWithNewestId->forceFill(['created_at' => '2026-12-23 08:00:00'])->save();

        NgDetail::create([
            'blister_insert_id' => $newerProductionWithOlderId->id,
            'jenis_ng' => 'Benda Asing / Kotor',
            'jumlah_ng' => 1250,
        ]);
        NgDetail::create([
            'blister_insert_id' => $newestProductionWithNewestId->id,
            'jenis_ng' => 'Komponen Tidak Lengkap',
            'jumlah_ng' => 35,
        ]);

        $this->actingAs($user)
            ->get(route('operator1.dashboard'))
            ->assertOk()
            ->assertViewHas('riwayatBlister', fn ($batches): bool => $batches->pluck('no_batch')->all() === [
                'NEWER-LAST',
                'NEWER-FIRST',
                'OLDER-PRODUCTION',
            ])
            ->assertSee('Op. Moulding: Andi')
            ->assertSee('4.100')
            ->assertSee('1.250')
            ->assertSee('2.950')
            ->assertSee('1.500');
    }

    #[DataProvider('invalidNgCombinations')]
    public function test_ng_type_and_quantity_must_be_validly_paired(
        ?string $jenisNg,
        ?int $qtyNg,
        string $expectedError,
    ): void {
        $user = $this->createOperator();
        $product = $this->createProduct();
        $payload = $this->validProductionPayload($product);
        $payload['jenis_ng'] = $jenisNg;
        $payload['qty_ng'] = $qtyNg;

        $this->actingAs($user)
            ->from(route('operator1.dashboard'))
            ->post(route('operator1.blister.store'), $payload)
            ->assertRedirect(route('operator1.dashboard'))
            ->assertSessionHasErrors($expectedError);

        $this->assertDatabaseCount('blister_inserts', 0);
        $this->assertDatabaseCount('ng_details', 0);
    }

    public static function invalidNgCombinations(): array
    {
        return [
            'positive quantity requires a type' => [null, 3, 'jenis_ng'],
            'selected type requires a quantity' => ['Lainnya', null, 'qty_ng'],
            'selected type requires a positive quantity' => ['Lainnya', 0, 'qty_ng'],
            'type must be from the supported list' => ['Jenis NG bebas', 3, 'jenis_ng'],
        ];
    }

    public function test_empty_ng_type_and_zero_or_missing_quantity_are_allowed(): void
    {
        $user = $this->createOperator();
        $product = $this->createProduct();

        foreach ([0, null] as $index => $qtyNg) {
            $payload = $this->validProductionPayload($product);
            $payload['no_batch'] = '26L15-NG-'.$index;
            $payload['jenis_ng'] = null;
            $payload['qty_ng'] = $qtyNg;

            $this->actingAs($user)
                ->post(route('operator1.blister.store'), $payload)
                ->assertRedirect(route('operator1.dashboard'))
                ->assertSessionHasNoErrors();
        }

        $this->assertDatabaseCount('blister_inserts', 2);
        $this->assertDatabaseCount('ng_details', 0);
        $this->assertDatabaseHas('blister_inserts', ['qty_ng' => 0]);
    }

    public function test_operator_moulding_name_is_required_to_store_a_batch(): void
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

        $this->actingAs($user)
            ->post(route('operator1.blister.store'), [
                'product_id' => $product->id,
                'no_batch' => '26L15B',
                'tanggal_produksi' => '2026-12-15',
                'qty_pass' => 100,
                'qty_ng' => 0,
            ])
            ->assertSessionHasErrors('operator_moulding');

        $this->assertDatabaseCount('blister_inserts', 0);
    }

    private function createOperator(): User
    {
        return User::unguarded(fn (): User => User::create([
            'name' => 'Operator Blister',
            'username' => 'operator-blister',
            'email' => 'operator-blister@example.com',
            'password' => 'password123',
            'role' => 'operator_1',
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

    /**
     * @return array<string, int|string>
     */
    private function validProductionPayload(Product $product): array
    {
        return [
            'product_id' => $product->id,
            'no_batch' => '26L15-VALID',
            'tanggal_produksi' => '2026-12-15',
            'operator_moulding' => 'Andi',
            'qty_pass' => 100,
        ];
    }
}
