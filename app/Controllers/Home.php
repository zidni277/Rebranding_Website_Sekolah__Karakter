<?php

namespace App\Controllers;

use App\Models\BeritaModel;

class Home extends BaseController
{
    public function index()
    {
        $beritaModel = new BeritaModel();
        // Ubah 'disetujui' jadi 'approved' supaya data muncul
        $berita = $beritaModel->where('status', 'approved')->orderBy('created_at', 'DESC')->findAll();
       
        $keyword = $this->request->getGet('q');

        if ($keyword) {
            $berita = $beritaModel
                ->like('judul', $keyword)
                ->orLike('isi', $keyword)
                ->where('status', 'approved')
                ->orderBy('created_at', 'DESC')
                ->findAll();
        } else {
            $berita = $beritaModel
                ->where('status', 'approved')
                ->orderBy('created_at', 'DESC')
                ->findAll();
        }

        return view('beranda', [
        'title' => 'Beranda',
        'berita' => $berita,
        'keyword' => $keyword
         ]);

    }

    public function tentang()
    {
        return view('tentang', ['title' => 'Tentang PPK']);
    }

    public function kontak()
    {
        return view('kontak', ['title' => 'Kontak']);
    }
}
