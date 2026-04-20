<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    // --- TAMBAHKAN BARIS INI ---
    protected $fillable = [
    'name',
    'min_capacity',
    'max_capacity', // <--- Tambahkan ini
    'price',
    'description',
];
    // ---------------------------
}
