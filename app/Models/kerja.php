<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kerja extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'kerja';

    // Primary key jika bukan 'id'
    protected $primaryKey = 'id';

    // Kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'posisi',
        'kualifikasi',
        'job_desk',
        'lokasi',
        'jurusan',
    ];
}