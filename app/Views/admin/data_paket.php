<?= $this->extend('admin/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Data Paket</h5>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
        Tambah Data
    </button>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Paket Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('paket/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="namaPaket" class="form-label">Nama Paket</label>
                        <input type="text" class="form-control" id="namaPaket" name="namaPaket" required>
                    </div>
                    <div class="mb-3">
                        <label for="hargaPaket" class="form-label">Harga Paket</label>
                        <input type="number" class="form-control" id="hargaPaket" name="hargaPaket" required>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsiPaket" class="form-label">Deskripsi Paket</label>
                        <textarea class="form-control" id="deskripsiPaket" name="deskripsiPaket" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="durasiPaket" class="form-label">Durasi Paket</label>
                        <input type="text" class="form-control" id="durasiPaket" name="durasiPaket"
                            placeholder="Contoh: 12 Pertemuan, 3 Bulan">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="isActive" name="isActive" value="1"
                                checked>
                            <label class="form-check-label" for="isActive">Aktif</label>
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Paket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editNamaPaket" class="form-label">Nama Paket</label>
                        <input type="text" class="form-control" id="editNamaPaket" name="namaPaket" required>
                    </div>
                    <div class="mb-3">
                        <label for="editHargaPaket" class="form-label">Harga Paket</label>
                        <input type="number" class="form-control" id="editHargaPaket" name="hargaPaket" required>
                    </div>
                    <div class="mb-3">
                        <label for="editDeskripsiPaket" class="form-label">Deskripsi Paket</label>
                        <textarea class="form-control" id="editDeskripsiPaket" name="deskripsiPaket"
                            rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editDurasiPaket" class="form-label">Durasi Paket</label>
                        <input type="text" class="form-control" id="editDurasiPaket" name="durasiPaket">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="editIsActive" name="isActive" value="1">
                            <label class="form-check-label" for="editIsActive">Aktif</label>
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
                    <p>Apakah Anda yakin ingin menghapus paket ini?</p>
                    <p class="fw-bold" id="hapusNamaPaket"></p>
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
            <th>Nama Paket</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Durasi Paket</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($paket)): ?>
        <?php $no = 1; foreach ($paket as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['namaPaket'] ?></td>
            <td><?= $row['deskripsiPaket'] ?? '-' ?></td>
            <td>Rp <?= number_format($row['hargaPaket'], 0, ',', '.') ?></td>
            <td><?= $row['durasiPaket'] ?? '-' ?></td>
            <td>
                <?php if ($row['isActive'] == 1): ?>
                <span class="badge bg-success">Aktif</span>
                <?php else: ?>
                <span class="badge bg-secondary">Tidak Aktif</span>
                <?php endif; ?>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?= $row['id'] ?>"
                    data-nama="<?= $row['namaPaket'] ?>" data-harga="<?= $row['hargaPaket'] ?>"
                    data-deskripsi="<?= $row['deskripsiPaket'] ?>" data-durasi="<?= $row['durasiPaket'] ?>"
                    data-active="<?= $row['isActive'] ?>" data-bs-toggle="modal" data-bs-target="#editModal">
                    Edit
                </button>
                <button type="button" class="btn btn-sm btn-danger hapus-btn" data-id="<?= $row['id'] ?>"
                    data-nama="<?= $row['namaPaket'] ?>" data-bs-toggle="modal" data-bs-target="#hapusModal">
                    Hapus
                </button>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
            <td colspan="7" class="text-center">Tidak ada data paket</td>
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
            const nama = this.getAttribute('data-nama');
            const harga = this.getAttribute('data-harga');
            const deskripsi = this.getAttribute('data-deskripsi');
            const durasi = this.getAttribute('data-durasi');
            const isActive = this.getAttribute('data-active');

            document.getElementById('editNamaPaket').value = nama;
            document.getElementById('editHargaPaket').value = harga;
            document.getElementById('editDeskripsiPaket').value = deskripsi;
            document.getElementById('editDurasiPaket').value = durasi;
            document.getElementById('editIsActive').checked = (isActive === '1');

            // Set action form
            document.getElementById('editForm').action = '<?= base_url('paket/update/') ?>' +
                id;
        });
    });

    // Hapus modal
    const hapusButtons = document.querySelectorAll('.hapus-btn');
    hapusButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');

            document.getElementById('hapusNamaPaket').textContent = nama;
            document.getElementById('hapusForm').action = '<?= base_url('paket/delete/') ?>' +
                id;
        });
    });

    // Notifikasi flash message
    <?php if (session()->getFlashdata('success')): ?>
    alert('<?= session()->getFlashdata('success') ?>');
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
    alert('<?= session()->getFlashdata('error') ?>');
    <?php endif; ?>
});
</script>

<?= $this->endSection() ?>