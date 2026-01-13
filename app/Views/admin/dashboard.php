<?= $this->extend('admin/main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4"><?= $title ?? 'Dashboard Admin' ?></h4>
                <p class="mb-4"><?= $content ?? 'Selamat datang di halaman admin Cadenza Music Jayapura' ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Cards -->
<div class="row">
    <!-- Total Siswa -->
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light-primary d-flex align-items-center justify-content-center"
                        style="width: 45px; height: 45px;">
                        <i class="ti ti-aperture text-primary fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Total Siswa</h6>
                        <h4 class="mb-0"><?= $jumlahSiswa ?? 0 ?></h4>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="<?= base_url('siswa') ?>" class="text-decoration-none">
                        <span class="text-muted">Lihat detail</span>
                        <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Instruktur -->
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light-success d-flex align-items-center justify-content-center"
                        style="width: 45px; height: 45px;">
                        <i class="ti ti-man text-success fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Total Instruktur</h6>
                        <h4 class="mb-0"><?= $jumlahInstruktur ?? 0 ?></h4>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="<?= base_url('instruktur') ?>" class="text-decoration-none">
                        <span class="text-muted">Lihat detail</span>
                        <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Paket -->
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light-warning d-flex align-items-center justify-content-center"
                        style="width: 45px; height: 45px;">
                        <i class="ti ti-package text-warning fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Total Paket</h6>
                        <h4 class="mb-0"><?= $jumlahPaket ?? 0 ?></h4>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="<?= base_url('paket') ?>" class="text-decoration-none">
                        <span class="text-muted">Lihat detail</span>
                        <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Testimoni -->
    <div class="col-lg-3 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="rounded-circle bg-light-info d-flex align-items-center justify-content-center"
                        style="width: 45px; height: 45px;">
                        <i class="ti ti-report text-info fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Total Testimoni</h6>
                        <h4 class="mb-0"><?= $jumlahTestimoni ?? 0 ?></h4>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="<?= base_url('testimoni') ?>" class="text-decoration-none">
                        <span class="text-muted">Lihat detail</span>
                        <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Aksi Cepat</h5>
                <div class="row mt-3">
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('siswa/create') ?>" class="text-decoration-none">
                            <div class="card bg-light-primary border-0">
                                <div class="card-body text-center">
                                    <i class="ti ti-user-plus fs-2 text-primary"></i>
                                    <h6 class="mt-2 mb-0">Tambah Siswa</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('instruktur/create') ?>" class="text-decoration-none">
                            <div class="card bg-light-success border-0">
                                <div class="card-body text-center">
                                    <i class="ti ti-user-plus fs-2 text-success"></i>
                                    <h6 class="mt-2 mb-0">Tambah Instruktur</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('galeri/create') ?>" class="text-decoration-none">
                            <div class="card bg-light-warning border-0">
                                <div class="card-body text-center">
                                    <i class="ti ti-photo-plus fs-2 text-warning"></i>
                                    <h6 class="mt-2 mb-0">Tambah Galeri</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="<?= base_url('testimoni/create') ?>" class="text-decoration-none">
                            <div class="card bg-light-info border-0">
                                <div class="card-body text-center">
                                    <i class="ti ti-message-plus fs-2 text-info"></i>
                                    <h6 class="mt-2 mb-0">Tambah Testimoni</h6>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Informasi Sistem</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="ti ti-info-circle me-2"></i> Tentang Cadenza Music</h6>
                                <p class="text-muted mb-0">
                                    Sistem manajemen untuk lembaga musik Cadenza Music Jayapura.
                                    Sistem ini membantu dalam pengelolaan data siswa, instruktur, nilai, paket, galeri,
                                    dan testimoni.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6><i class="ti ti-bell me-2"></i> Notifikasi</h6>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="ti ti-circle-check text-success me-2"></i>
                                        Sistem berjalan dengan normal
                                    </li>
                                    <li class="mb-2">
                                        <i class="ti ti-circle-check text-success me-2"></i>
                                        Semua modul aktif
                                    </li>
                                    <li class="mb-0">
                                        <i class="ti ti-clock me-2"></i>
                                        Terakhir diperbarui: <?= date('d M Y H:i') ?>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    border-radius: 10px;
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-5px);
}

.rounded-circle {
    border-radius: 50% !important;
}

.bg-light-primary {
    background-color: rgba(94, 114, 228, 0.1) !important;
}

.bg-light-success {
    background-color: rgba(40, 199, 111, 0.1) !important;
}

.bg-light-warning {
    background-color: rgba(255, 159, 67, 0.1) !important;
}

.bg-light-info {
    background-color: rgba(45, 206, 233, 0.1) !important;
}
</style>

<?= $this->endSection() ?>