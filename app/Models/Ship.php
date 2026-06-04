<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ship extends Model
{
    use HasFactory;

    // Tambahkan 'is_checked' di dalam tanda kurung siku ini
    protected $fillable = [
        'nama_pt',
        'nama_kapal',
        'is_checked',
        'Type',
        'pic',
        'status_pembayaran'
    ];
}
