<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nomor_surat',
        'jenis_surat',
        'pengirim_penerima',
        'perihal',
        'tanggal_surat',
    ];

    // Atau bisa juga menggunakan $guarded = [] untuk mengizinkan semua field
    // protected $guarded = [];
}