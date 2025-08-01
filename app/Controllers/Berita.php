<?php

namespace App\Controllers;
use App\Models\BeritaModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\I18n\Time;
use Cocur\Slugify\Slugify;

class Berita extends BaseController
{
    // Menampilkan form upload berita
    public function upload()
    {
        return view('upload_berita', [
            'title' => 'Upload Berita'
        ]);
    }

    public function form()
    {
        return view('berita/form', [
            'title' => 'Form Berita'
        ]);
    }

    public function save()
    {
        $beritaModel = new BeritaModel();

        $judul = $this->request->getPost('judul');
        helper('url');

        if (empty($judul)) {
            return redirect()->back()->withInput()->with('error', 'Judul berita harus diisi');
        }

        $slug = url_title($judul, '-', true);
        if (empty($slug)) {
            $slug = 'berita-' . time();
        }

        $gambar = $this->request->getFile('gambar');
        if (!$gambar->isValid()) {
            return redirect()->back()->withInput()->with('error', 'Gagal upload gambar');
        }

        $namaGambar = $gambar->getRandomName();
        $gambar->move('uploads', $namaGambar);

        $beritaModel->save([
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_wa' => $this->request->getPost('no_wa'),
            'judul' => $judul,
            'slug' => $slug,
            'isi' => $this->request->getPost('isi'),
            'kategori' => $this->request->getPost('kategori'),
            'gambar' => $namaGambar,
            'status' => 'pending'
        ]);

        return redirect()->to('/')->with('pesan', 'Berita berhasil dikirim dan menunggu persetujuan admin.');
    }


    public function admin()
    {
        $beritaModel = new \App\Models\BeritaModel();
        $data['berita_pending'] = $beritaModel->where('status', 'pending')->findAll();

        return view('berita/admin', $data);
    }

    public function acc($id)
    {
        $beritaModel = new \App\Models\BeritaModel();
        // Ubah 'disetujui' jadi 'approved' sesuai enum database
        $beritaModel->update($id, ['status' => 'approved']);

        return redirect()->to('/admin')->with('pesan', 'Berita berhasil disetujui.');
    }

    public function detail($slug)
{
    $beritaModel = new \App\Models\BeritaModel();
    $berita = $beritaModel->where('slug', $slug)
                          ->where('status', 'approved')
                          ->first();

    if (!$berita) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Berita tidak ditemukan.");
    }

    return view('berita/detail', ['berita' => $berita]);
}

    public function index()
    {
        $beritaModel = new \App\Models\BeritaModel();
        $data['berita'] = $beritaModel->where('status', 'approved')->findAll();

        return view('berita/index', $data);
    }

}
