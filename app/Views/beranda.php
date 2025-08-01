<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="slider-background-collage">
    <div class="slider-track-collage">
        <!-- Asli -->
        <?php foreach ($berita as $row): ?>
            <?php if ($row['status'] === 'approved'): ?>
                <div class="collage-item">
                    <img src="<?= base_url('uploads/' . esc($row['gambar'])) ?>" alt="Slide">
                </div>
            <?php endif; ?>
        <?php endforeach; ?>

        <!-- Duplikat (mirror loop) -->
        <?php foreach ($berita as $row): ?>
            <?php if ($row['status'] === 'approved'): ?>
                <div class="collage-item">
                    <img src="<?= base_url('uploads/' . esc($row['gambar'])) ?>" alt="Slide">
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>


<div class="search-container">
    <form method="get" action="<?= base_url('/') ?>">
        <input type="text" name="q" placeholder="Telusuri berita" value="<?= esc($keyword ?? '') ?>">
        <button type="submit" class="button button-search">Cari</button>
    </form>
</div>


<div class="icon-container">
    <div class="icon-card" data-kategori="Religius" style="background-color: #5c3b6f;">
        <img src="<?= base_url('assets/img/icon-religius.png') ?>">
        <p>Religius</p>
    </div>
    <div class="icon-card" data-kategori="Nasionalisme" style="background-color: #2e9486;">
        <img src="<?= base_url('assets/img/icon-nasionalisme.png') ?>">
        <p>Nasionalisme</p>
    </div>
    <div class="icon-card" data-kategori="Mandiri" style="background-color: #d65a4b;">
        <img src="<?= base_url('assets/img/icon-mandiri.png') ?>">
        <p>Mandiri</p>
    </div>
    <div class="icon-card" data-kategori="Gotong Royong" style="background-color: #ebc842;">
        <img src="<?= base_url('assets/img/icon-gotongroyong.png') ?>">
        <p>Gotong Royong</p>
    </div>
    <div class="icon-card" data-kategori="Integritas" style="background-color: #b4db4c;">
        <img src="<?= base_url('assets/img/icon-integritas.png') ?>">
        <p>Integritas</p>
    </div>
</div>

<a href="<?= base_url('/') ?>" class="button button-show-all">Tampilkan Semua Berita</a>


<!-- Bagian Tambahan: Menampilkan daftar berita yang sudah di-ACC -->
<div class="news-section">
    <h3 class="news-title">
    <span class="news-label">NEWS</span> 
    <em>UPDATE</em>
    </h3>
    <hr>

    <div id="news-wrapper">
        <?php foreach ($berita as $row): ?>
            <?php if ($row['status'] == 'approved'): ?>
                <div class="news-card" data-kategori="<?= esc($row['kategori']) ?>" style="display: flex; margin-bottom: 30px; border-bottom: 1px solid black; padding-bottom: 10px;">
                    <div class="news-image">
                        <img src="<?= base_url('uploads/' . esc($row['gambar'])) ?>" alt="Gambar Berita" style="width: 300px;">
                    </div>
                    <div class="news-content" style="margin-left: 20px;">
                        <h4>
                            <a href="<?= base_url('berita/' . esc($row['slug'])) ?>">
                                <?= esc($row['judul']) ?>
                            </a>
                        </h4>
                        <p><?= esc($row['nama']) ?> | <?= date('d M Y, H:i', strtotime($row['created_at'])) ?> WIB</p>
                        <?php
                        // Tentukan warna berdasarkan kategori
                        $warnaKategori = [
                            'Religius' => '#5c3b6f',
                            'Nasionalisme' => '#2e9486',
                            'Mandiri' => '#d65a4b',
                            'Gotong Royong' => '#ebc842',
                            'Integritas' => '#b4db4c',
                        ];

                        // Ambil warna yang sesuai
                        $warnaLabel = $warnaKategori[$row['kategori']] ?? '#777';
                        ?>

                        <span style="padding: 5px 10px; background-color: <?= $warnaLabel ?>; color: white; border-radius: 10px;">
                            <?= esc($row['kategori']) ?>
                        </span>

                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const iconCards = document.querySelectorAll(".icon-card");
        const newsCards = document.querySelectorAll(".news-card");

        iconCards.forEach(icon => {
            icon.addEventListener("click", function () {
                const kategori = this.getAttribute("data-kategori");

                newsCards.forEach(news => {
                    if (news.getAttribute("data-kategori") === kategori) {
                        news.style.display = "flex";
                    } else {
                        news.style.display = "none";
                    }
                });
            });
        });
    });
</script>
<script>
    document.getElementById("resetFilter").addEventListener("click", function () {
        document.querySelectorAll(".news-card").forEach(news => {
            news.style.display = "flex";
        });
    });
</script>

<?= $this->include('footer') ?>

<?= $this->endSection() ?>
