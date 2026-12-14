<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengguna untuk 3 Aktor TracePack
       User::create([
            'name' => 'Budi Santoso',
            'username' => 'operator1',
            'email' => 'op1@nipro.co.id',
            'password' => Hash::make('password123'),
            'role' => 'operator_1',
        ]);

        User::create([
            'name' => 'Siti Aminah',
            'username' => 'operator2',
            'email' => 'op2@nipro.co.id',
            'password' => Hash::make('password123'),
            'role' => 'operator_2',
        ]);

        User::create([
            'name' => 'Andi Wijaya',
            'username' => 'supervisor',
            'email' => 'spv@nipro.co.id',
            'password' => Hash::make('password123'),
            'role' => 'supervisor',
        ]);

        // 2. Data Master Produk Dept 4 (AVF, Safelet Cath, Wing Cath)
        Product::create([
            'nama_produk' => 'AVF Needle 16G (Single)',
            'jenis_blister' => 'Blister Single Pack',
            'target_pcs_per_box' => 50,
        ]);

        Product::create([
            'nama_produk' => 'AVF Needle 17G (2-Pack)',
            'jenis_blister' => 'Blister 2-Pack (A+V)',
            'target_pcs_per_box' => 50,
        ]);

        Product::create([
            'nama_produk' => 'Safelet Cath 20G (Pink)',
            'jenis_blister' => 'Blister Straight',
            'target_pcs_per_box' => 50,
        ]);

        Product::create([
            'nama_produk' => 'Safelet Cath 22G (Blue)',
            'jenis_blister' => 'Blister Straight',
            'target_pcs_per_box' => 50,
        ]);

        Product::create([
            'nama_produk' => 'Wing Cath 20G (Pink)',
            'jenis_blister' => 'Blister Winged',
            'target_pcs_per_box' => 50,
        ]);

        Product::create([
            'nama_produk' => 'Wing Cath 22G (Blue)',
            'jenis_blister' => 'Blister Winged',
            'target_pcs_per_box' => 50,
        ]);
    }
}
