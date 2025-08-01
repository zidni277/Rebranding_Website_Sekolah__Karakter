<h1>Daftar Berita</h1>
<?php foreach ($berita as $b): ?>
    <h3><a href="<?= base_url('berita/' . $b['slug']) ?>"><?= esc($b['judul']) ?></a></h3>
    <p><?= esc(substr($b['isi'], 0, 100)) ?>...</p>
<?php endforeach ?>
