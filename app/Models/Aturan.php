<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aturan extends Model
{
    use HasFactory;

    protected $table = 'aturan';

    protected $fillable = ['kode', 'penyebab_id', 'cf'];

    protected $casts = [
        'cf' => 'float',
    ];

    public function penyebab()
    {
        return $this->belongsTo(Penyebab::class);
    }

    public function gejala()
    {
        return $this->belongsToMany(Gejala::class, 'aturan_gejala');
    }
}
