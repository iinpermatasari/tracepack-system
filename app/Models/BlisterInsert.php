<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlisterInsert extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',
        'no_batch',
        'tanggal_produksi',
        'operator_moulding',
        'qty_pass',
        'qty_ng',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ngDetails()
    {
        return $this->hasMany(NgDetail::class);
    }

    public function boxes()
    {
        return $this->hasMany(Box::class);
    }
}
