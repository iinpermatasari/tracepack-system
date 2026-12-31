<?php

namespace Tests\Feature;

use App\Models\BlisterInsert;
use App\Models\Box;
use App\Models\NgDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SupervisorDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_supervisor_can_filter_batches_by_search_date_and_box_status(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $packingOperator = $this->createUser('operator_2');
        $operator->update(['name' => 'nAME ONE']);
        $matchingBatch = $this->createBatch($operator, 'LOT-MATCH', '2026-12-15', 3800, 2);
        $matchingBatch->update(['operator_moulding' => 'mOULDING PERSON']);
        $this->createBox($packingOperator, $matchingBatch, '2026-12-15', 50, 'Rework');
        $otherBatch = $this->createBatch($operator, 'LOT-OLD', '2026-12-14', 80, 3);
        $this->createBox($packingOperator, $otherBatch, '2026-12-14', 50, 'OK');

        $response = $this->actingAs($supervisor)->get(route('supervisor.dashboard', [
            'q' => 'LOT-',
            'from' => '2026-12-15',
            'to' => '2026-12-15',
            'status' => 'Rework',
        ]));

        $response->assertOk()
            ->assertSee('LOT-MATCH')
            ->assertDontSee('LOT-OLD')
            ->assertSee('Operator (Moulding & Blister)')
            ->assertSee('Moulding:')
            ->assertSee('Moulding Person')
            ->assertSee('Blister:')
            ->assertSee('Name One')
            ->assertSee('15/12/2026')
            ->assertSee('50 / 3.800 pcs')
            ->assertSee('3.800')
            ->assertSee('class="nav-link active fw-semibold text-nipro"', false)
            ->assertSee('progress-bar bg-primary', false)
            ->assertSee('aria-valuenow="1"', false)
            ->assertViewHas(
                'batches',
                fn ($batches): bool => $batches->total() === 1
                    && $batches->first()->id === $matchingBatch->id
                    && $batches->first()->relationLoaded('user'),
            )
            ->assertViewHas('summary', [
                'batch_count' => 1,
                'qty_pass' => 3800,
                'qty_ng' => 2,
                'box_count' => 1,
            ])
            ->assertViewHas(
                'chartData',
                fn (array $chartData): bool => $chartData['ng']['labels'] === ['Lainnya / Tidak Dirinci']
                    && $chartData['ng']['values'] === [2],
            );
    }

    public function test_supervisor_batch_pagination_is_bootstrap_styled_and_keeps_filters(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $packingOperator = $this->createUser('operator_2');
        $filters = [
            'q' => 'LOT-PAGINATED',
            'from' => '2026-12-15',
            'to' => '2026-12-15',
            'status' => 'OK',
        ];

        for ($batchNumber = 1; $batchNumber <= 12; $batchNumber++) {
            $batch = $this->createBatch(
                $operator,
                sprintf('LOT-PAGINATED-%02d', $batchNumber),
                '2026-12-15',
                200,
            );
            $this->createBox($packingOperator, $batch, '2026-12-15', 50, 'OK');
        }

        $response = $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard', $filters));

        $response->assertOk()
            ->assertSee('Showing', false)
            ->assertSee('class="pagination"', false)
            ->assertSee('class="page-item active"', false)
            ->assertSee('.monitoring-pagination .page-item.active .page-link', false)
            ->assertSee('background-color: #004397;', false)
            ->assertViewHas(
                'batches',
                fn ($batches): bool => $batches->perPage() === 10
                    && $batches->total() === 12
                    && $batches->count() === 10
                    && str_contains($batches->url(2), 'q=LOT-PAGINATED')
                    && str_contains($batches->url(2), 'from=2026-12-15')
                    && str_contains($batches->url(2), 'to=2026-12-15')
                    && str_contains($batches->url(2), 'status=OK')
                    && str_contains($batches->url(2), 'page=2'),
            );

        $this->assertSame(1, substr_count($response->getContent(), 'Showing'));
    }

    public function test_supervisor_charts_group_results_and_apply_production_date_filters(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $packingOperator = $this->createUser('operator_2');
        $inRangeBatch = $this->createBatch($operator, 'CHART-IN-RANGE', '2026-12-15', 800, 7, 'Product A');
        $outOfRangeBatch = $this->createBatch($operator, 'CHART-OUT-OF-RANGE', '2026-12-16', 2000, 20, 'Product B');
        $this->createBox($packingOperator, $inRangeBatch, '2026-12-15', 50, 'OK');
        $this->createBox($packingOperator, $outOfRangeBatch, '2026-12-16', 50, 'OK');
        NgDetail::create([
            'blister_insert_id' => $inRangeBatch->id,
            'jenis_ng' => 'Seal Bocor / Terbuka',
            'jumlah_ng' => 1,
        ]);
        NgDetail::create([
            'blister_insert_id' => $inRangeBatch->id,
            'jenis_ng' => 'Seal Bocor / Terbuka',
            'jumlah_ng' => 2,
        ]);
        NgDetail::create([
            'blister_insert_id' => $outOfRangeBatch->id,
            'jenis_ng' => 'Seal Bocor / Terbuka',
            'jumlah_ng' => 50,
        ]);

        $response = $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard', [
                'from' => '2026-12-15',
                'to' => '2026-12-15',
            ]));

        $response->assertOk()
            ->assertViewHas('chartData', fn (array $chartData): bool => $chartData === [
                'production' => [
                    'labels' => ['Product A'],
                    'ok' => [800],
                    'ng' => [7],
                ],
                'ng' => [
                    'labels' => ['Seal Bocor / Terbuka', 'Lainnya / Tidak Dirinci'],
                    'values' => [3, 4],
                ],
            ]);
        $response->assertViewHas('summary', [
            'batch_count' => 1,
            'qty_pass' => 800,
            'qty_ng' => 7,
            'box_count' => 1,
        ])->assertViewHas(
            'chartData',
            fn (array $chartData): bool => array_sum($chartData['ng']['values']) === 7,
        );
        $response->assertSee('Total Hasil Produksi OK per Produk')
            ->assertSee('data: productionData.ok', false)
            ->assertDontSee('data: productionData.ng', false)
            ->assertDontSee("yAxisID: 'y1'", false)
            ->assertSee('`OK: ${ok.toLocaleString(\'id-ID\')} pcs`', false)
            ->assertSee('`NG: ${ng.toLocaleString(\'id-ID\')} pcs (${ngPercentage}%)`', false)
            ->assertSee('Sesuai rentang tanggal produksi')
            ->assertSee('beginAtZero: true', false)
            ->assertSee('callback: (value) => value.toLocaleString(\'id-ID\')', false)
            ->assertSee('borderRadius: 6', false)
            ->assertSee('grid: {', false)
            ->assertSee('display: false', false)
            ->assertSee('id="ng-chart-legend"', false)
            ->assertSee('const totalNg = ngData.values.reduce', false)
            ->assertSee('quantity.textContent = `${value.toLocaleString(\'id-ID\')} pcs`;', false)
            ->assertSee('percent.textContent = `/ ${percentage.toLocaleString(\'id-ID\', { maximumFractionDigits: 1 })}%`;', false)
            ->assertSee("const ngColors = ['#dc3545', '#fd7e14', '#ffc107', '#6f42c1', '#20c997', '#6c757d'];", false)
            ->assertSee('style="height: 220px; position: relative;"', false);
    }

    public function test_completed_batch_uses_success_progress_color(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $packingOperator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-COMPLETE', '2026-12-15', 100);
        $this->createBox($packingOperator, $batch, '2026-12-15', 100, 'OK');

        $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard'))
            ->assertOk()
            ->assertSee('progress-bar bg-success', false);
    }

    public function test_dashboard_escapes_product_names_in_chart_script_data(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $this->createBatch(
            $operator,
            'LOT-SCRIPT',
            '2026-12-15',
            100,
            productName: '<script>alert(1)</script>',
        );

        $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard'))
            ->assertOk()
            ->assertSee('\u003Cscript\u003Ealert(1)\u003C\/script\u003E', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_supervisor_can_view_a_batch_trace_with_box_and_ng_details(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $packingOperator = $this->createUser('operator_2');
        $operator->update(['name' => 'nAME ONE']);
        $packingOperator->update(['name' => 'pACKING operator']);
        $batch = $this->createBatch(
            $operator,
            'LOT-TRACE',
            '2026-12-15',
            3800,
            1250,
            '<script>alert(1)</script>',
        );
        $batch->update(['operator_moulding' => 'mOULDING PERSON']);
        NgDetail::create([
            'blister_insert_id' => $batch->id,
            'jenis_ng' => 'Seal Bocor / Terbuka',
            'jumlah_ng' => 1250,
        ]);
        $this->createBox($packingOperator, $batch, '2026-12-16', 40, 'Rework');
        $this->createBox($packingOperator, $batch, '2026-12-16', 50, 'OK');
        $this->createBox($packingOperator, $batch, '2026-12-16', 50, 'OK');

        $response = $this->actingAs($supervisor)
            ->get(route('supervisor.batches.show', $batch));

        $response->assertOk()
            ->assertSee('LOT-TRACE')
            ->assertSee('Tahap 1: Moulding')
            ->assertSee('Tahap 2: Blister Insert')
            ->assertSee('Tahap 3: Packing')
            ->assertSee('detail=1', false)
            ->assertSee('Moulding Person')
            ->assertSee('Name One')
            ->assertSee('Packing Operator')
            ->assertSee('3.800 pcs')
            ->assertSee('1.250 pcs')
            ->assertSee('Seal Bocor / Terbuka')
            ->assertSee('Ringkasan status box')
            ->assertSee('Box OK')
            ->assertSee('Box Rework')
            ->assertSee('<span class="badge text-bg-success">2</span>', false)
            ->assertSee('<span class="badge text-bg-warning">1</span>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertViewHas('packedPcs', 140)
            ->assertViewHas('remainingPcs', 3660)
            ->assertViewHas('okBoxCount', 2)
            ->assertViewHas('reworkBoxCount', 1)
            ->assertViewHas(
                'batch',
                fn (BlisterInsert $batch): bool => $batch->relationLoaded('user')
                    && $batch->relationLoaded('boxes')
                    && $batch->boxes->every(fn (Box $box): bool => $box->relationLoaded('user')),
            );
    }

    public function test_supervisor_trace_shows_zero_box_status_counts_when_no_boxes_are_recorded(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $batch = $this->createBatch($operator, 'LOT-EMPTY', '2026-12-15', 3800);

        $response = $this->actingAs($supervisor)
            ->get(route('supervisor.batches.show', $batch));

        $response->assertOk()
            ->assertSee('Ringkasan status box')
            ->assertSee('<span class="badge text-bg-success">0</span>', false)
            ->assertSee('<span class="badge text-bg-warning">0</span>', false)
            ->assertViewHas('okBoxCount', 0)
            ->assertViewHas('reworkBoxCount', 0);
    }

    public function test_supervisor_can_export_a_filtered_batch_recap_csv_safely(): void
    {
        $this->travelTo('2026-12-20 12:00:00');
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $packingOperator = $this->createUser('operator_2');
        $operator->update(['name' => 'aNDI bUDI']);
        $packingOperator->update(['name' => 'pACKING operator']);
        $batchWithoutBox = $this->createBatch($operator, 'CSV-EMPTY', '2026-12-15', 60, 2);
        $batchWithoutBox->update(['operator_moulding' => '=1+1']);
        $batchWithBox = $this->createBatch($operator, 'CSV-BOX', '2026-12-16', 70);
        $batchWithBox->update(['operator_moulding' => 'mOULDING person']);
        $this->createBox($packingOperator, $batchWithBox, '2026-12-16', 50, 'Rework');
        $this->createBox($packingOperator, $batchWithBox, '2026-12-17', 15, 'OK');
        $this->createBatch($operator, 'EXCLUDED', '2026-12-16', 30);

        $response = $this->actingAs($supervisor)->get(route('supervisor.report', ['q' => 'CSV-']));

        $response->assertStreamed()
            ->assertDownload('tracepack-rekap-semua-batch-20261220.csv')
            ->assertStreamedContent(
                "Batch,Produk,\"Tanggal Produksi\",\"Operator Moulding\",\"Operator Blister\",\"Qty OK\",\"Qty NG\",\"Total Box\",\"Total Pcs Packed\",\"Sisa Pcs\",\"Box OK\",\"Box Rework\"\n"
                ."CSV-EMPTY,\"AVF Needle 16G\",2026-12-15,'=1+1,\"Andi Budi\",60,2,0,0,60,0,0\n"
                .'CSV-BOX,"AVF Needle 16G",2026-12-16,"Moulding Person","Andi Budi",70,0,2,65,5,1,1'."\n",
            );
    }

    public function test_supervisor_can_export_a_batch_as_box_level_traceability(): void
    {
        $this->travelTo('2026-12-20 12:00:00');
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $packingOperator = $this->createUser('operator_2');
        $operator->update(['name' => 'aNDI bUDI']);
        $packingOperator->update(['name' => 'pACKING operator']);
        $batch = $this->createBatch($operator, 'CSV-DETAIL', '2026-12-15', 100, 5);
        $batch->update(['operator_moulding' => 'mOULDING PERSON']);
        $okBox = $this->createBox($packingOperator, $batch, '2026-12-16', 50, 'OK');
        $reworkBox = $this->createBox($packingOperator, $batch, '2026-12-17', 25, 'Rework');

        $response = $this->actingAs($supervisor)
            ->get(route('supervisor.report', ['q' => 'CSV-DETAIL', 'detail' => 1]));

        $response->assertStreamed()
            ->assertDownload('tracepack-batch-CSV-DETAIL-20261220.csv')
            ->assertStreamedContent(
                "Batch,Produk,\"Tanggal Produksi\",\"Operator Moulding\",\"Operator Blister\",\"ID Box\",\"Tanggal Packing\",\"Qty Per Box\",\"Status Box\",\"Operator Packing\"\n"
                .'CSV-DETAIL,"AVF Needle 16G",2026-12-15,"Moulding Person","Andi Budi",'.$okBox->id.',2026-12-16,50,OK,"Packing Operator"'."\n"
                .'CSV-DETAIL,"AVF Needle 16G",2026-12-15,"Moulding Person","Andi Budi",'.$reworkBox->id.',2026-12-17,25,Rework,"Packing Operator"'."\n",
            );
    }

    public function test_supervisor_can_find_a_batch_by_box_id(): void
    {
        $supervisor = $this->createUser('supervisor');
        $operator = $this->createUser('operator_1');
        $packingOperator = $this->createUser('operator_2');
        $batch = $this->createBatch($operator, 'LOT-BOX-ID', '2026-12-15', 100);
        $batch->update(['operator_moulding' => 'Moulding A']);
        $batch->product->update(['nama_produk' => 'Widget A']);
        $this->createBox($packingOperator, $batch, '2026-12-15', 50, 'OK');

        $response = $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard', ['q' => '1']));

        $response->assertOk()
            ->assertSee('LOT-BOX-ID')
            ->assertViewHas(
                'batches',
                fn ($batches): bool => $batches->total() === 1
                    && $batches->first()->id === $batch->id,
            );
    }

    public function test_supervisor_cannot_filter_with_a_reversed_production_date_range(): void
    {
        $supervisor = $this->createUser('supervisor');

        $this->actingAs($supervisor)
            ->get(route('supervisor.dashboard', [
                'from' => '2026-12-16',
                'to' => '2026-12-15',
            ]))
            ->assertSessionHasErrors('to');
    }

    public function test_guest_is_redirected_from_supervisor_dashboard(): void
    {
        $this->get(route('supervisor.dashboard'))
            ->assertRedirect(route('login'));
    }

    #[DataProvider('nonSupervisorRoles')]
    public function test_non_supervisors_are_forbidden_from_supervisor_dashboard(string $role): void
    {
        $this->actingAs($this->createUser($role))
            ->get(route('supervisor.dashboard'))
            ->assertForbidden();
    }

    public static function nonSupervisorRoles(): array
    {
        return [
            'operator 1' => ['operator_1'],
            'operator 2' => ['operator_2'],
        ];
    }

    private function createUser(string $role): User
    {
        return User::unguarded(fn (): User => User::create([
            'name' => 'Operator '.$role,
            'username' => $role,
            'email' => $role.'@example.com',
            'password' => 'password123',
            'role' => $role,
        ]));
    }

    private function createBatch(
        User $operator,
        string $batchNumber,
        string $productionDate,
        int $qtyPass,
        int $qtyNg = 0,
        string $productName = 'AVF Needle 16G',
    ): BlisterInsert {
        $product = Product::create([
            'nama_produk' => $productName,
            'jenis_blister' => 'Blister Single Pack',
            'target_pcs_per_box' => 50,
        ]);

        return BlisterInsert::create([
            'user_id' => $operator->id,
            'product_id' => $product->id,
            'no_batch' => $batchNumber,
            'tanggal_produksi' => $productionDate,
            'operator_moulding' => 'Operator '.$operator->role,
            'qty_pass' => $qtyPass,
            'qty_ng' => $qtyNg,
        ]);
    }

    private function createBox(
        User $operator,
        BlisterInsert $batch,
        string $packingDate,
        int $quantity,
        string $status,
    ): Box {
        return Box::create([
            'blister_insert_id' => $batch->id,
            'user_id' => $operator->id,
            'tanggal_packing' => $packingDate,
            'total_pcs_box' => $quantity,
            'status_box' => $status,
        ]);
    }
}
