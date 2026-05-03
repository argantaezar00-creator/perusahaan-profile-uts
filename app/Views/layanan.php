<?= $this->extend('layout') ?>
<?= $this->section('title') ?>Layanan<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="pagetitle"><h1>Layanan Kami</h1></div>
<section class="section">
    <div class="row">
        <div class="col-md-4"><div class="card"><div class="card-body"><h5 class="card-title">Web Development</h5><p>Pembuatan website profesional untuk kebutuhan bisnis.</p></div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body"><h5 class="card-title">Mobile Apps</h5><p>Pengembangan aplikasi Android dan iOS.</p></div></div></div>
        <div class="col-md-4"><div class="card"><div class="card-body"><h5 class="card-title">Digital Marketing</h5><p>Strategi pemasaran digital untuk meningkatkan penjualan.</p></div></div></div>
    </div>
</section>
<?= $this->endSection() ?>