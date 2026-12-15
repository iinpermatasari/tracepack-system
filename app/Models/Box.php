<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Box extends Model
{
    protected $fillable = [
        'blister_insert_id',
        'user_id',
        'tanggal_packing',
        'total_pcs_box',
        'status_box',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_packing' => 'date',
        ];
    }

    public function blisterInsert()
    {
        return $this->belongsTo(BlisterInsert::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
