<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['nama_produk', 'jenis_blister', 'target_pcs_per_box'];

    public function blisterInserts()
    {
        return $this->hasMany(BlisterInsert::class);
    }
}
