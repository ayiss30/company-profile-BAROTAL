<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prakerin extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'prakerin';

    // Primary key jika bukan 'id'
    protected $primaryKey = 'id';

    // Kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'posisi',
        'lokasi',
        'jurusan',
    ];
}
