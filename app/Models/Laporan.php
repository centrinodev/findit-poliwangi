<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Override;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    protected $fillable = [
        'kode_laporan',
        'nama_barang',
        'deskripsi',
        'lokasi_temuan',
        'tanggal_temuan',
        'path_foto_barang',
        'nama_pelapor',
        'nomor_wa',
        'pin_laporan',
        'status'
    ];

    protected $hidden = [
        'pin_laporan'
    ];

    protected function casts(): array
    {
        return [
            'tanggal_temuan' => 'date'
        ];
    }
}
