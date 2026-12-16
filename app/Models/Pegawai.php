<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    public const DEPARTEMEN_LIST = [
        'Produksi',
        'Quality Control',
        'Engineering',
        'PPIC',
        'IT',
        'HRD & GA',
        'Finance',
    ];

    public const STATUS_PEGAWAI_LIST = [
        'Tetap',
        'Kontrak',
        'Magang',
    ];

    public const STATUS_AKTIF_LIST = [
        'Aktif',
        'Nonaktif',
    ];

    public const JENIS_KELAMIN_LIST = [
        'Laki-laki',
        'Perempuan',
    ];

    protected $fillable = [
        'nip',
        'nama_lengkap',
        'email',
        'no_telepon',
        'jenis_kelamin',
        'departemen',
        'jabatan',
        'status_pegawai',
        'tanggal_masuk',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
        ];
    }
}