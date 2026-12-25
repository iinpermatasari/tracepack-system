<?php

namespace Tests\Feature;

use App\Models\BlisterInsert;
use App\Models\Box;
use App\Models\NgDetail;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\ProductionDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProductionDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_seeder_creates_consistent_production_data_and_is_idempotent(): void
    {
        $this->travelTo('2026-12-26 12:00:00');
        $this->seed(ProductionDemoSeeder::class);

        $batchNumbers = [
            '26L12A',
            '26L12B',
            '26L13A',
            '26L13B',
            '26L14A',
            '26L14B',
            '26L15A',
            '26L15B',
            '26L16A',
            '26L16B',
            '26L17A',
            '26L17B',
            '26L18A',
            '26L18B',
            '26L19A',
        ];
        $batches = BlisterInsert::query()
            ->whereIn('no_batch', $batchNumbers)
            ->with(['ngDetails', 'boxes'])
            ->get()
            ->keyBy('no_batch');

        $this->assertCount(15, $batches);
        $this->assertSame(2, User::query()->where('role', 'operator_1')->count());
        $this->assertSame(2, User::query()->where('role', 'operator_2')->count());
        $this->assertSame(1, User::query()->where('role', 'supervisor')->count());
        $this->assertSame(5, Product::query()->count());
        $this->assertTrue(Hash::check(
            'password123',
            User::query()->where('username', 'rizki.blister')->value('password'),
        ));

        foreach ($batches as $batch) {
            $productionDate = $batch->tanggal_produksi;
            $this->assertTrue($productionDate >= now('Asia/Jakarta')->subDays(14)->toDateString());
            $this->assertTrue($productionDate <= now('Asia/Jakarta')->toDateString());
            $this->assertSame((int) $batch->qty_ng, (int) $batch->ngDetails->sum('jumlah_ng'));

            foreach ($batch->boxes as $box) {
                $this->assertSame($productionDate, $box->tanggal_packing->toDateString());
                $this->assertTrue($box->total_pcs_box > 0 && $box->total_pcs_box <= 50);
            }
        }

        $completeBatch = $batches->get('26L12A');
        $this->assertSame(
            (int) $completeBatch->qty_pass,
            (int) $completeBatch->boxes->sum('total_pcs_box'),
        );

        $partialBatch = $batches->get('26L15A');
        $partialPackingRatio = $partialBatch->boxes->sum('total_pcs_box') / $partialBatch->qty_pass;
        $this->assertTrue($partialPackingRatio >= 0.4 && $partialPackingRatio <= 0.7);
        $this->assertCount(0, $batches->get('26L18A')->boxes);
        $this->assertTrue(Box::query()->where('status_box', 'Rework')->count() > 0);

        $firstRunCounts = [
            'users' => User::query()->count(),
            'products' => Product::query()->count(),
            'batches' => BlisterInsert::query()->count(),
            'ng_details' => NgDetail::query()->count(),
            'boxes' => Box::query()->count(),
        ];

        $this->travelTo('2026-12-27 12:00:00');
        $this->seed(ProductionDemoSeeder::class);

        $this->assertSame($firstRunCounts, [
            'users' => User::query()->count(),
            'products' => Product::query()->count(),
            'batches' => BlisterInsert::query()->count(),
            'ng_details' => NgDetail::query()->count(),
            'boxes' => Box::query()->count(),
        ]);

        $this->assertSame(
            '2026-12-27',
            BlisterInsert::query()->where('no_batch', '26L19A')->value('tanggal_produksi'),
        );
        $this->assertSame(
            0,
            Box::query()
                ->where('blister_insert_id', $batches->get('26L12A')->id)
                ->where('tanggal_packing', '!=', '2026-12-13')
                ->count(),
        );
    }
}
