<?php

namespace App\Controllers;

use App\Models\BeritaModel;

class Admin extends BaseController
{
    public function index()
    {
        $model = new BeritaModel();
        $data['berita_pending'] = $model->where('status', 'pending')->findAll();
        return view('admin', $data);
    }

    public function acc($id)
    {
        $model = new BeritaModel();
        $model->update($id, ['status' => 'approved']);
        session()->setFlashdata('pesan', 'Berita berhasil disetujui.');
        return redirect()->to('/admin');
    }
}
