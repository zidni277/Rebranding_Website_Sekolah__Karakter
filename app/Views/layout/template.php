<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? esc($title) : 'DISDIK Kota Semarang' ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
    <div class="navbar">
        <div class="logo">
            <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo">
        </div>
        <div class="menu">
            <a href="<?= base_url('/') ?>">Beranda</a>
            <a href="<?= base_url('/tentang') ?>">Tentang PPK</a>
            <a href="<?= base_url('/kontak') ?>">Kontak</a>
            <a href="<?= base_url('upload-berita') ?>" class="btn-upload">Upload berita +</a>
            
        </div>
    </div>

    <div class="content">
        <?= $this->renderSection('content') ?>
    </div>
</body>
</html>
