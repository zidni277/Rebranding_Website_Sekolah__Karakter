<?php

namespace App\Models;
use CodeIgniter\Model;

class BeritaModel extends Model
{
    protected $table = 'berita';
    protected $allowedFields = [
        'nama', 'email', 'no_wa', 'judul', 'slug', 'isi', 'gambar', 'kategori', 'status'
    ];
}
