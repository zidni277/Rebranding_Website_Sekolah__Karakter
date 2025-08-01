<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="berita-detail-container">
    <h1 class="berita-detail-judul"><?= esc($berita['judul']) ?></h1>

    <?php if (!empty($berita['gambar'])) : ?>
        <img src="<?= base_url('uploads/' . $berita['gambar']) ?>" alt="Gambar Berita" class="berita-detail-gambar">
    <?php endif; ?>

    <p class="berita-detail-isi"><?= esc($berita['isi']) ?></p>
    
    <p class="berita-detail-info">
        <strong>Penulis:</strong> <?= esc($berita['nama']) ?> |
        <strong>Tanggal:</strong> <?= date('d F Y', strtotime($berita['created_at'] ?? date('Y-m-d'))) ?>
    </p>

    <!-- Komentar -->
    <div class="berita-detail-komentar-box">
        <h3 class="berita-detail-komentar-header">Tinggalkan Komentar</h3>
        <form>
            <label for="nama" class="berita-detail-label">Nama</label>
            <input type="text" id="nama" class="berita-detail-input">

            <label for="email" class="berita-detail-label">Email</label>
            <input type="email" id="email" class="berita-detail-input">

            <label for="komentar" class="berita-detail-label">Komentar</label>
            <textarea id="komentar" class="berita-detail-textarea"></textarea>

            <button type="submit" class="berita-detail-button">Kirim</button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
