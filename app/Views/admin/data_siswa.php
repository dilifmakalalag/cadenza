<?= $this->extend('admin/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Data Siswa</h5>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
        <i class="bi bi-plus-circle"></i> Tambah Data
    </button>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('siswa/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="namaSiswa" class="form-label">Nama Siswa <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="namaSiswa" name="namaSiswa" required>
                            </div>
                            <div class="mb-3">
                                <label for="tempatLahir" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" id="tempatLahir" name="tempatLahir">
                            </div>
                            <div class="mb-3">
                                <label for="tanggalLahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="tanggalLahir" name="tanggalLahir">
                            </div>
                            <div class="mb-3">
                                <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="jenisKelamin" name="jenisKelamin">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="noTelepon" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" id="noTelepon" name="noTelepon">
                            </div>
                            <div class="mb-3">
                                <label for="namaOrtu" class="form-label">Nama Orang Tua</label>
                                <input type="text" class="form-control" id="namaOrtu" name="namaOrtu">
                            </div>
                            <div class="mb-3">
                                <label for="noTeleponOrtu" class="form-label">No. Telepon Orang Tua</label>
                                <input type="text" class="form-control" id="noTeleponOrtu" name="noTeleponOrtu">
                            </div>
                            <div class="mb-3">
                                <label for="pilihanPaket" class="form-label">Pilihan Paket</label>
                                <input type="text" class="form-control" id="pilihanPaket" name="pilihanPaket">
                            </div>
                            <div class="mb-3">
                                <label for="pilihanInstrumen" class="form-label">Pilihan Instrumen</label>
                                <input type="text" class="form-control" id="pilihanInstrumen" name="pilihanInstrumen">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editNamaSiswa" class="form-label">Nama Siswa <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editNamaSiswa" name="namaSiswa" required>
                            </div>
                            <div class="mb-3">
                                <label for="editTempatLahir" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" id="editTempatLahir" name="tempatLahir">
                            </div>
                            <div class="mb-3">
                                <label for="editTanggalLahir" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="editTanggalLahir" name="tanggalLahir">
                            </div>
                            <div class="mb-3">
                                <label for="editJenisKelamin" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="editJenisKelamin" name="jenisKelamin">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="editAlamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="editAlamat" name="alamat" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editNoTelepon" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" id="editNoTelepon" name="noTelepon">
                            </div>
                            <div class="mb-3">
                                <label for="editNamaOrtu" class="form-label">Nama Orang Tua</label>
                                <input type="text" class="form-control" id="editNamaOrtu" name="namaOrtu">
                            </div>
                            <div class="mb-3">
                                <label for="editNoTeleponOrtu" class="form-label">No. Telepon Orang Tua</label>
                                <input type="text" class="form-control" id="editNoTeleponOrtu" name="noTeleponOrtu">
                            </div>
                            <div class="mb-3">
                                <label for="editPilihanPaket" class="form-label">Pilihan Paket</label>
                                <input type="text" class="form-control" id="editPilihanPaket" name="pilihanPaket">
                            </div>
                            <div class="mb-3">
                                <label for="editPilihanInstrumen" class="form-label">Pilihan Instrumen</label>
                                <input type="text" class="form-control" id="editPilihanInstrumen"
                                    name="pilihanInstrumen">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="hapusModal" tabindex="-1" aria-labelledby="hapusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="hapusModalLabel">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="hapusForm" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data siswa ini?</p>
                    <p class="fw-bold" id="hapusNamaSiswa"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tabel Data -->
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Tempat/Tgl Lahir</th>
            <th>Jenis Kelamin</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Orang Tua</th>
            <th>Paket</th>
            <th>Instrumen</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($siswa)): ?>
        <?php $no = 1; foreach ($siswa as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['namaSiswa'] ?></td>
            <td><?= $row['tempatLahir'] ?>, <?= date('d/m/Y', strtotime($row['tanggalLahir'])) ?></td>
            <td><?= $row['jenisKelamin'] ?></td>
            <td><?= $row['alamat'] ?></td>
            <td><?= $row['noTelepon'] ?></td>
            <td>
                <?= $row['namaOrtu'] ?><br>
                <small class="text-muted"><?= $row['noTeleponOrtu'] ?></small>
            </td>
            <td><?= $row['pilihanPaket'] ?></td>
            <td><?= $row['pilihanInstrumen'] ?></td>
            <td>
                <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?= $row['id'] ?>"
                    data-nama-siswa="<?= htmlspecialchars($row['namaSiswa']) ?>"
                    data-tempat-lahir="<?= htmlspecialchars($row['tempatLahir']) ?>"
                    data-tanggal-lahir="<?= $row['tanggalLahir'] ?>" data-jenis-kelamin="<?= $row['jenisKelamin'] ?>"
                    data-alamat="<?= htmlspecialchars($row['alamat']) ?>"
                    data-no-telepon="<?= htmlspecialchars($row['noTelepon']) ?>"
                    data-nama-ortu="<?= htmlspecialchars($row['namaOrtu']) ?>"
                    data-no-telepon-ortu="<?= htmlspecialchars($row['noTeleponOrtu']) ?>"
                    data-pilihan-paket="<?= htmlspecialchars($row['pilihanPaket']) ?>"
                    data-pilihan-instrumen="<?= htmlspecialchars($row['pilihanInstrumen']) ?>" data-bs-toggle="modal"
                    data-bs-target="#editModal">
                    Edit
                </button>
                <button type="button" class="btn btn-sm btn-danger hapus-btn" data-id="<?= $row['id'] ?>"
                    data-nama="<?= htmlspecialchars($row['namaSiswa']) ?>" data-bs-toggle="modal"
                    data-bs-target="#hapusModal">
                    Hapus
                </button>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
            <td colspan="10" class="text-center">Tidak ada data siswa</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- JavaScript untuk modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit modal
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const namaSiswa = this.getAttribute('data-nama-siswa');
            const tempatLahir = this.getAttribute('data-tempat-lahir');
            const tanggalLahir = this.getAttribute('data-tanggal-lahir');
            const jenisKelamin = this.getAttribute('data-jenis-kelamin');
            const alamat = this.getAttribute('data-alamat');
            const noTelepon = this.getAttribute('data-no-telepon');
            const namaOrtu = this.getAttribute('data-nama-ortu');
            const noTeleponOrtu = this.getAttribute('data-no-telepon-ortu');
            const pilihanPaket = this.getAttribute('data-pilihan-paket');
            const pilihanInstrumen = this.getAttribute('data-pilihan-instrumen');

            document.getElementById('editNamaSiswa').value = namaSiswa;
            document.getElementById('editTempatLahir').value = tempatLahir;
            document.getElementById('editTanggalLahir').value = tanggalLahir;
            document.getElementById('editJenisKelamin').value = jenisKelamin;
            document.getElementById('editAlamat').value = alamat;
            document.getElementById('editNoTelepon').value = noTelepon;
            document.getElementById('editNamaOrtu').value = namaOrtu;
            document.getElementById('editNoTeleponOrtu').value = noTeleponOrtu;
            document.getElementById('editPilihanPaket').value = pilihanPaket;
            document.getElementById('editPilihanInstrumen').value = pilihanInstrumen;

            // Set action form
            document.getElementById('editForm').action = '<?= base_url('siswa/update/') ?>' +
            id;
        });
    });

    // Hapus modal
    const hapusButtons = document.querySelectorAll('.hapus-btn');
    hapusButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');

            document.getElementById('hapusNamaSiswa').textContent = nama;
            document.getElementById('hapusForm').action = '<?= base_url('siswa/delete/') ?>' +
                id;
        });
    });

    // Notifikasi flash message dengan SweetAlert
    <?php if (session()->getFlashdata('success')): ?>
    Swal.fire({
        icon: 'success',
        title: 'Sukses',
        text: '<?= session()->getFlashdata('success') ?>',
        timer: 3000,
        showConfirmButton: false
    });
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: '<?= session()->getFlashdata('error') ?>',
        timer: 3000,
        showConfirmButton: false
    });
    <?php endif; ?>
});
</script>

<?= $this->endSection() ?>