<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<style>
    body.admin-body-admin {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8fafc;
        color: #2c3e50;
        margin: 40px;
    }
    h1.admin-title-admin {
        font-size: 2.5rem;
        text-align: center;
        margin-bottom: 30px;
        color: #34495e;
        letter-spacing: 1.2px;
        font-weight: 700;
    }
    div.admin-flash-admin {
        max-width: 1000px;
        margin: 0 auto 30px auto;
        background-color: #d1f0d1;
        color: #2d662d;
        padding: 15px 20px;
        border-left: 6px solid #27ae60;
        box-shadow: 0 2px 6px rgba(39, 174, 96, 0.3);
        border-radius: 5px;
        font-weight: 600;
        font-size: 1rem;
    }
    table.admin-table-admin {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        border-collapse: separate;
        border-spacing: 0 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        background-color: white;
        border-radius: 12px;
        overflow: hidden;
    }
    table.admin-table-admin th.admin-th-admin {
        background-color: #2980b9;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        padding: 15px 20px;
        text-align: left;
        letter-spacing: 0.03em;
    }
    table.admin-table-admin td.admin-td-admin {
        background-color: #f9fbfc;
        padding: 15px 20px;
        vertical-align: middle;
        font-size: 0.95rem;
        color: #34495e;
        box-shadow: inset 0 -1px 0 #dce6ef;
    }
    table.admin-table-admin tr.admin-tr-admin:hover td.admin-td-admin {
        background-color: #d6e9fb;
    }
    img.admin-img-admin {
        border-radius: 8px;
        box-shadow: 0 2px 7px rgba(0,0,0,0.12);
        width: 100px;
        height: auto;
        object-fit: cover;
    }
    a.admin-link-admin {
        background-color: #27ae60;
        color: white;
        text-decoration: none;
        padding: 10px 18px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.9rem;
        box-shadow: 0 3px 8px rgba(39, 174, 96, 0.4);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
        display: inline-block;
    }
    a.admin-link-admin:hover {
        background-color: #1e874b;
        box-shadow: 0 4px 10px rgba(30, 135, 75, 0.6);
        cursor: pointer;
        text-decoration: none;
    }
</style>

<h1 class="admin-title-admin">Daftar Berita Pending</h1>

<?php if(session()->getFlashdata('pesan')): ?>
    <div class="admin-flash-admin"><?= session()->getFlashdata('pesan'); ?></div>
<?php endif; ?>

<table class="admin-table-admin">
    <tr class="admin-tr-admin">
        <th class="admin-th-admin">Nama</th>
        <th class="admin-th-admin">Judul</th>
        <th class="admin-th-admin">Isi</th>
        <th class="admin-th-admin">Kategori</th>
        <th class="admin-th-admin">Gambar</th>
        <th class="admin-th-admin">Aksi</th>
    </tr>
    <?php foreach($berita_pending as $berita): ?>
    <tr class="admin-tr-admin">
        <td class="admin-td-admin"><?= esc($berita['nama']) ?></td>
        <td class="admin-td-admin"><?= esc($berita['judul']) ?></td>
        <td class="admin-td-admin"><?= esc($berita['isi']) ?></td>
        <td class="admin-td-admin"><?= esc($berita['kategori']) ?></td>
        <td class="admin-td-admin"><img class="admin-img-admin" src="/uploads/<?= esc($berita['gambar']) ?>" alt="Gambar berita"></td>
        <td class="admin-td-admin">
            <a class="admin-link-admin" href="/admin/acc/<?= $berita['id'] ?>">Setujui</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?= $this->endSection() ?>
