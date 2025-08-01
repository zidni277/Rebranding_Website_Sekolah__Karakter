<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="kontak-container">
    <h1>KONTAK</h1>
    <div class="kontak-grid">
        <div class="kontak-item">
            <img src="<?= base_url('assets/img/1.png') ?>" alt="Telp">
            <h3>Telp</h3>
            <p>Telp: 024-8412180<br>
               Fax: 024-8317752<br>
               Whatsapp: 0882-2537-7580</p>
        </div>
        <div class="kontak-item">
            <img src="<?= base_url('assets/img/2.png') ?>" alt="Lokasi">
            <h3>Lokasi</h3>
            <p>Jl. Dr. Wahidin 118 Semarang</p>
        </div>
        <div class="kontak-item">
            <img src="<?= base_url('assets/img/3.png') ?>" alt="Email">
            <h3>Email</h3>
            <p>disdik.semarangkota@gmail.com<br>
               disdik@semarangkota.go.id</p>
        </div>
    </div>
</div>
<?= $this->include('footer') ?>
<?= $this->endSection() ?>
