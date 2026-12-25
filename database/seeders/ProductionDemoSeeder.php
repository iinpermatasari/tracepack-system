<?php

namespace Database\Seeders;

use App\Models\BlisterInsert;
use App\Models\NgDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProductionDemoSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = $this->seedUsers();
        $products = $this->seedProducts();

        /** @var list<array{
         *     no_batch: string,
         *     days_ago: int,
         *     product: string,
         *     qty_pass: int,
         *     qty_ng: int,
         *     operator_moulding: string,
         *     blister_username: string,
         *     packing_username: string,
         *     packing_percent: int,
         *     rework_boxes: int,
         *     ng_type: string
         * }> $batchDefinitions
         */
        $batchDefinitions = [
            ['no_batch' => '26L12A', 'days_ago' => 14, 'product' => 'avf_16g', 'qty_pass' => 4575, 'qty_ng' => 12, 'operator_moulding' => 'Andi', 'blister_username' => 'operator1', 'packing_username' => 'operator2', 'packing_percent' => 100, 'rework_boxes' => 1, 'ng_type' => 'Benda Asing / Kotor'],
            ['no_batch' => '26L12B', 'days_ago' => 13, 'product' => 'avf_17g', 'qty_pass' => 3250, 'qty_ng' => 4, 'operator_moulding' => 'Hendra', 'blister_username' => 'blister_rizki', 'packing_username' => 'packing_dedi', 'packing_percent' => 100, 'rework_boxes' => 0, 'ng_type' => 'Komponen Tidak Lengkap'],
            ['no_batch' => '26L13A', 'days_ago' => 12, 'product' => 'safelet_20g', 'qty_pass' => 2750, 'qty_ng' => 0, 'operator_moulding' => 'Wahyu', 'blister_username' => 'operator1', 'packing_username' => 'operator2', 'packing_percent' => 100, 'rework_boxes' => 0, 'ng_type' => 'Benda Asing / Kotor'],
            ['no_batch' => '26L13B', 'days_ago' => 11, 'product' => 'safelet_22g', 'qty_pass' => 5000, 'qty_ng' => 23, 'operator_moulding' => 'Joko', 'blister_username' => 'blister_rizki', 'packing_username' => 'packing_dedi', 'packing_percent' => 100, 'rework_boxes' => 2, 'ng_type' => 'Produk Cacat / Patah / Bengkok'],
            ['no_batch' => '26L14A', 'days_ago' => 10, 'product' => 'wing_24g', 'qty_pass' => 3750, 'qty_ng' => 7, 'operator_moulding' => 'Taufik', 'blister_username' => 'operator1', 'packing_username' => 'operator2', 'packing_percent' => 100, 'rework_boxes' => 0, 'ng_type' => 'Dimensi Tidak Sesuai / Burry'],
            ['no_batch' => '26L14B', 'days_ago' => 9, 'product' => 'avf_16g', 'qty_pass' => 2250, 'qty_ng' => 0, 'operator_moulding' => 'Agus', 'blister_username' => 'blister_rizki', 'packing_username' => 'packing_dedi', 'packing_percent' => 100, 'rework_boxes' => 0, 'ng_type' => 'Seal Bocor / Terbuka'],
            ['no_batch' => '26L15A', 'days_ago' => 8, 'product' => 'avf_17g', 'qty_pass' => 4800, 'qty_ng' => 18, 'operator_moulding' => 'Andi', 'blister_username' => 'operator1', 'packing_username' => 'operator2', 'packing_percent' => 40, 'rework_boxes' => 0, 'ng_type' => 'Blister Penyok / Sobek'],
            ['no_batch' => '26L15B', 'days_ago' => 7, 'product' => 'safelet_20g', 'qty_pass' => 3650, 'qty_ng' => 3, 'operator_moulding' => 'Hendra', 'blister_username' => 'blister_rizki', 'packing_username' => 'packing_dedi', 'packing_percent' => 55, 'rework_boxes' => 1, 'ng_type' => 'Benda Asing / Kotor'],
            ['no_batch' => '26L16A', 'days_ago' => 6, 'product' => 'safelet_22g', 'qty_pass' => 2400, 'qty_ng' => 0, 'operator_moulding' => 'Wahyu', 'blister_username' => 'operator1', 'packing_username' => 'operator2', 'packing_percent' => 60, 'rework_boxes' => 0, 'ng_type' => 'Komponen Tidak Lengkap'],
            ['no_batch' => '26L16B', 'days_ago' => 5, 'product' => 'wing_24g', 'qty_pass' => 3100, 'qty_ng' => 15, 'operator_moulding' => 'Joko', 'blister_username' => 'blister_rizki', 'packing_username' => 'operator2', 'packing_percent' => 68, 'rework_boxes' => 0, 'ng_type' => 'Produk Cacat / Patah / Bengkok'],
            ['no_batch' => '26L17A', 'days_ago' => 4, 'product' => 'avf_16g', 'qty_pass' => 4200, 'qty_ng' => 5, 'operator_moulding' => 'Taufik', 'blister_username' => 'operator1', 'packing_username' => 'packing_dedi', 'packing_percent' => 45, 'rework_boxes' => 1, 'ng_type' => 'Dimensi Tidak Sesuai / Burry'],
            ['no_batch' => '26L17B', 'days_ago' => 3, 'product' => 'avf_17g', 'qty_pass' => 1850, 'qty_ng' => 2, 'operator_moulding' => 'Agus', 'blister_username' => 'blister_rizki', 'packing_username' => 'operator2', 'packing_percent' => 65, 'rework_boxes' => 0, 'ng_type' => 'Seal Bocor / Terbuka'],
            ['no_batch' => '26L18A', 'days_ago' => 2, 'product' => 'safelet_20g', 'qty_pass' => 2950, 'qty_ng' => 0, 'operator_moulding' => 'Andi', 'blister_username' => 'operator1', 'packing_username' => 'packing_dedi', 'packing_percent' => 0, 'rework_boxes' => 0, 'ng_type' => 'Blister Penyok / Sobek'],
            ['no_batch' => '26L18B', 'days_ago' => 1, 'product' => 'safelet_22g', 'qty_pass' => 3400, 'qty_ng' => 10, 'operator_moulding' => 'Hendra', 'blister_username' => 'blister_rizki', 'packing_username' => 'operator2', 'packing_percent' => 0, 'rework_boxes' => 0, 'ng_type' => 'Benda Asing / Kotor'],
            ['no_batch' => '26L19A', 'days_ago' => 0, 'product' => 'wing_24g', 'qty_pass' => 4100, 'qty_ng' => 6, 'operator_moulding' => 'Wahyu', 'blister_username' => 'operator1', 'packing_username' => 'packing_dedi', 'packing_percent' => 0, 'rework_boxes' => 0, 'ng_type' => 'Komponen Tidak Lengkap'],
        ];

        foreach ($batchDefinitions as $definition) {
            $productionDate = now('Asia/Jakarta')->startOfDay()->subDays($definition['days_ago'])->toDateString();
            $product = $products[$definition['product']];
            $blisterOperator = $users[$definition['blister_username']];
            $packingOperator = $users[$definition['packing_username']];

            $batch = BlisterInsert::query()->updateOrCreate(
                ['no_batch' => $definition['no_batch']],
                [
                    'product_id' => $product->id,
                    'user_id' => $blisterOperator->id,
                    'tanggal_produksi' => $productionDate,
                    'operator_moulding' => $definition['operator_moulding'],
                    'qty_pass' => $definition['qty_pass'],
                    'qty_ng' => $definition['qty_ng'],
                ],
            );

            if ($definition['qty_ng'] > 0) {
                NgDetail::query()->updateOrCreate(
                    [
                        'blister_insert_id' => $batch->id,
                        'jenis_ng' => $definition['ng_type'],
                    ],
                    ['jumlah_ng' => $definition['qty_ng']],
                );
            }

            $this->seedBoxes(
                $batch,
                $packingOperator,
                $productionDate,
                (int) $product->target_pcs_per_box,
                $definition['qty_pass'],
                $definition['packing_percent'],
                $definition['rework_boxes'],
            );
        }
    }

    /**
     * @return array{operator1: User, blister_rizki: User, operator2: User, packing_dedi: User, supervisor: User}
     */
    private function seedUsers(): array
    {
        $definitions = [
            'operator1' => [
                'name' => 'Budi Santoso',
                'username' => 'operator1',
                'email' => 'op1@nipro.co.id',
                'role' => 'operator_1',
            ],
            'blister_rizki' => [
                'name' => 'Rizki Pratama',
                'username' => 'rizki.blister',
                'email' => 'rizki.blister@nipro.co.id',
                'role' => 'operator_1',
            ],
            'operator2' => [
                'name' => 'Siti Aminah',
                'username' => 'operator2',
                'email' => 'op2@nipro.co.id',
                'role' => 'operator_2',
            ],
            'packing_dedi' => [
                'name' => 'Dedi Saputra',
                'username' => 'dedi.packing',
                'email' => 'dedi.packing@nipro.co.id',
                'role' => 'operator_2',
            ],
            'supervisor' => [
                'name' => 'Andi Wijaya',
                'username' => 'supervisor',
                'email' => 'spv@nipro.co.id',
                'role' => 'supervisor',
            ],
        ];

        $users = [];

        foreach ($definitions as $key => $definition) {
            $users[$key] = User::query()->firstOrCreate(
                ['username' => $definition['username']],
                [
                    ...$definition,
                    'password' => Hash::make('password123'),
                ],
            );
        }

        return $users;
    }

    /**
     * @return array{avf_16g: Product, avf_17g: Product, safelet_20g: Product, safelet_22g: Product, wing_24g: Product}
     */
    private function seedProducts(): array
    {
        $definitions = [
            'avf_16g' => ['nama_produk' => 'AVF Needle 16G (Single)', 'jenis_blister' => 'Blister Single Pack'],
            'avf_17g' => ['nama_produk' => 'AVF Needle 17G (2-Pack)', 'jenis_blister' => 'Blister 2-Pack (A+V)'],
            'safelet_20g' => ['nama_produk' => 'Safelet Cath 20G (Pink)', 'jenis_blister' => 'Blister Straight'],
            'safelet_22g' => ['nama_produk' => 'Safelet Cath 22G (Blue)', 'jenis_blister' => 'Blister Straight'],
            'wing_24g' => ['nama_produk' => 'Wing Cath 24G', 'jenis_blister' => 'Blister Winged'],
        ];

        $products = [];

        foreach ($definitions as $key => $definition) {
            $products[$key] = Product::query()->updateOrCreate(
                ['nama_produk' => $definition['nama_produk']],
                [
                    'jenis_blister' => $definition['jenis_blister'],
                    'target_pcs_per_box' => 50,
                ],
            );
        }

        return $products;
    }

    private function seedBoxes(
        BlisterInsert $batch,
        User $packingOperator,
        string $packingDate,
        int $boxCapacity,
        int $qtyPass,
        int $packingPercent,
        int $reworkBoxCount,
    ): void {
        if ($packingPercent === 0) {
            return;
        }

        $batch->boxes()
            ->where('tanggal_packing', '!=', $packingDate)
            ->update(['tanggal_packing' => $packingDate]);

        $packedPcs = $packingPercent === 100
            ? $qtyPass
            : min($qtyPass, (int) ceil(($qtyPass * $packingPercent / 100) / $boxCapacity) * $boxCapacity);
        $boxSpecifications = [];

        for ($boxNumber = 0, $remainingPcs = $packedPcs; $remainingPcs > 0; $boxNumber++) {
            $boxSpecifications[] = [
                'user_id' => (int) $packingOperator->id,
                'tanggal_packing' => $packingDate,
                'total_pcs_box' => min($boxCapacity, $remainingPcs),
                'status_box' => $boxNumber < $reworkBoxCount ? 'Rework' : 'OK',
            ];
            $remainingPcs -= $boxCapacity;
        }

        $desiredCounts = [];
        $specificationsByKey = [];

        foreach ($boxSpecifications as $specification) {
            $key = $this->boxSpecificationKey($specification);
            $desiredCounts[$key] = ($desiredCounts[$key] ?? 0) + 1;
            $specificationsByKey[$key] = $specification;
        }

        $existingBoxesByKey = [];

        foreach ($batch->boxes()->get(['user_id', 'tanggal_packing', 'total_pcs_box', 'status_box']) as $existingBox) {
            $key = $this->boxSpecificationKey([
                'user_id' => (int) $existingBox->user_id,
                'tanggal_packing' => $existingBox->tanggal_packing->toDateString(),
                'total_pcs_box' => (int) $existingBox->total_pcs_box,
                'status_box' => $existingBox->status_box,
            ]);
            $existingBoxesByKey[$key][] = $existingBox;
        }

        foreach ($desiredCounts as $key => $desiredCount) {
            $existingBoxes = $existingBoxesByKey[$key] ?? [];
            $missingCount = $desiredCount - count($existingBoxes);

            for ($boxNumber = 0; $boxNumber < $missingCount; $boxNumber++) {
                // boxes has no natural unique key, so add only missing identical specifications on reruns.
                $batch->boxes()->create($specificationsByKey[$key]);
            }
        }
    }

    /**
     * @param  array{user_id: int, tanggal_packing: string, total_pcs_box: int, status_box: string}  $specification
     */
    private function boxSpecificationKey(array $specification): string
    {
        return implode('|', [
            $specification['user_id'],
            $specification['total_pcs_box'],
            $specification['status_box'],
        ]);
    }
}
