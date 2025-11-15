<?php

namespace App\Models;

use CodeIgniter\Model;

class PendidikanModel extends Model
{
    protected $table = 'pendidikan';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'jenjang',
        'jurusan',
        'institusi',
        'lokasi',
        'tahun_mulai',
        'tahun_selesai',
        'deskripsi',
        'urutan',
    ];
}

