<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyebab extends Model
{
    use HasFactory;

    protected $table = 'penyebab';

    protected $fillable = ['kode', 'nama', 'solusi'];

    public function aturan()
    {
        return $this->hasMany(Aturan::class);
    }
}
