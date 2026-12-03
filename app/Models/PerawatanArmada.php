<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerawatanArmada extends Model
{
    protected $table = 'perawatan_armada';

    public $timestamps = false;

    protected $fillable = [
        'nomor_seri',
        'tanggal_perawatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_perawatan' => 'date',
        ];
    }
}
