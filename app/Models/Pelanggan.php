<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    // Mendefinisikan nama tabel secara eksplisit
    protected $table = 'pelanggan';

    // Mendefinisikan kolom mana yang boleh diisi secara massal
    protected $fillable = [
        'nama',
        'email',
        'hp',
    ];
}