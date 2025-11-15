<?php

namespace App\Models;

use CodeIgniter\Model;

class PengalamanModel extends Model
{
    protected $table = 'pengalaman';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'judul',
        'peran',
        'perusahaan',
        'lokasi',
        'tahun_mulai',
        'tahun_selesai',
        'sedang',
        'utama',
        'highlight',
        'deskripsi',
        'urutan',
    ];
}

