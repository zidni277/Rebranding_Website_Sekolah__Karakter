<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<h2 class="form-title">Upload Berita</h2>
<form class="upload-form" action="<?= base_url('/upload-berita') ?>" method="post" enctype="multipart/form-data">
    <input type="text" name="nama" placeholder="Nama Lengkap" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="no_wa" placeholder="No. WhatsApp" required>
    <input type="text" name="judul" placeholder="Judul Berita" required>

    <select name="kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="Religius">Religius</option>
        <option value="Nasionalisme">Nasionalisme</option>
        <option value="Mandiri">Mandiri</option>
        <option value="Gotong Royong">Gotong Royong</option>
        <option value="Integritas">Integritas</option>
    </select>

    <textarea name="isi" placeholder="Isi berita..." rows="8" required></textarea>
    <input type="file" name="gambar" required>

    <button type="submit">Kirim Berita</button>
</form>
<?= $this->endSection() ?>
