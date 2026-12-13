<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NgDetail extends Model
{
    protected $fillable = ['blister_insert_id', 'jenis_ng', 'jumlah_ng'];

    public function blisterInsert()
    {
        return $this->belongsTo(BlisterInsert::class);
    }
}
