<?= $this->extend('admin/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Data Galeri Kegiatan</h5>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
        <i class="bi bi-plus-circle"></i> Tambah Kegiatan
    </button>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Kegiatan Galeri</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('galeri/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="namaKegiatan" class="form-label">Nama Kegiatan <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="namaKegiatan" name="namaKegiatan" required>
                            </div>
                            <div class="mb-3">
                                <label for="tanggalKegiatan" class="form-label">Tanggal Kegiatan <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggalKegiatan" name="tanggalKegiatan"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="photo" class="form-label">Foto Kegiatan <span
                                        class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="photo" name="photo" accept="image/*"
                                    required>
                                <small class="text-muted">Format: JPG, PNG, maksimal 2MB</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi Kegiatan</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="8"
                                    placeholder="Deskripsi kegiatan..."></textarea>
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
                <h5 class="modal-title" id="editModalLabel">Edit Kegiatan Galeri</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editNamaKegiatan" class="form-label">Nama Kegiatan <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editNamaKegiatan" name="namaKegiatan"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="editTanggalKegiatan" class="form-label">Tanggal Kegiatan <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="editTanggalKegiatan" name="tanggalKegiatan"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="editPhoto" class="form-label">Foto Kegiatan</label>
                                <input type="file" class="form-control" id="editPhoto" name="photo" accept="image/*">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                                <div id="currentPhoto" class="mt-2"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editDeskripsi" class="form-label">Deskripsi Kegiatan</label>
                                <textarea class="form-control" id="editDeskripsi" name="deskripsi" rows="8"></textarea>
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
                    <p>Apakah Anda yakin ingin menghapus kegiatan ini?</p>
                    <p class="fw-bold" id="hapusNama"></p>
                    <small class="text-danger">Foto yang terkait juga akan dihapus.</small>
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
<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Kegiatan</th>
                <th>Deskripsi</th>
                <th>Tanggal</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($galeri)): ?>
            <?php $no = 1; foreach ($galeri as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php if (!empty($row['photo'])): ?>
                    <img src="<?= base_url($row['photo']) ?>" alt="Foto Kegiatan"
                        style="width: 80px; height: 60px; object-fit: cover; border-radius: 4px;" data-bs-toggle="modal"
                        data-bs-target="#imageModal"
                        onclick="showImage('<?= base_url($row['photo']) ?>', '<?= htmlspecialchars($row['namaKegiatan']) ?>')"
                        class="cursor-pointer" onerror="this.src='<?= base_url('assets/images/default-image.jpg') ?>'">
                    <?php else: ?>
                    <div style="width: 80px; height: 60px; background-color: #f8f9fa; border-radius: 4px; 
                                display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-image" style="font-size: 24px; color: #6c757d;"></i>
                    </div>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['namaKegiatan']) ?></td>
                <td>
                    <div class="deskripsi-preview">
                        <?= nl2br(htmlspecialchars(mb_strimwidth($row['deskripsi'] ?? '', 0, 150, '...'))) ?>
                    </div>
                </td>
                <td>
                    <?= !empty($row['tanggalKegiatan']) ? date('d/m/Y', strtotime($row['tanggalKegiatan'])) : '-' ?>
                </td>
                <td>
                    <?= date('d/m/Y', strtotime($row['createdAt'])) ?>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?= $row['id'] ?>"
                        data-nama="<?= htmlspecialchars($row['namaKegiatan']) ?>"
                        data-deskripsi="<?= htmlspecialchars($row['deskripsi']) ?>"
                        data-tanggal="<?= $row['tanggalKegiatan'] ?>" data-photo="<?= $row['photo'] ?>"
                        data-bs-toggle="modal" data-bs-target="#editModal">
                        Edit
                    </button>
                    <button type="button" class="btn btn-sm btn-danger hapus-btn" data-id="<?= $row['id'] ?>"
                        data-nama="<?= htmlspecialchars($row['namaKegiatan']) ?>" data-bs-toggle="modal"
                        data-bs-target="#hapusModal">
                        Hapus
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">Tidak ada data galeri kegiatan</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Modal Preview Gambar -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Preview" class="img-fluid" style="max-height: 70vh;">
            </div>
        </div>
    </div>
</div>

<!-- CSS Tambahan -->
<style>
.deskripsi-preview {
    max-width: 300px;
    white-space: pre-line;
    word-wrap: break-word;
    max-height: 100px;
    overflow-y: auto;
}

.cursor-pointer {
    cursor: pointer;
    transition: transform 0.2s;
}

.cursor-pointer:hover {
    transform: scale(1.05);
}

.img-fluid {
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
</style>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit modal
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const deskripsi = this.getAttribute('data-deskripsi');
            const tanggal = this.getAttribute('data-tanggal');
            const photo = this.getAttribute('data-photo');

            // Fill form
            document.getElementById('editNamaKegiatan').value = nama;
            document.getElementById('editDeskripsi').value = deskripsi;
            document.getElementById('editTanggalKegiatan').value = tanggal;

            // Show current photo
            const currentPhotoDiv = document.getElementById('currentPhoto');
            if (photo) {
                currentPhotoDiv.innerHTML = `
                    <small>Foto saat ini:</small><br>
                    <img src="<?= base_url() ?>${photo}" alt="Current Photo" 
                         style="width: 150px; height: 100px; object-fit: cover; border-radius: 4px;" 
                         class="mt-1"
                         onerror="this.src='<?= base_url('assets/images/default-image.jpg') ?>'">
                `;
            } else {
                currentPhotoDiv.innerHTML = '<small class="text-muted">Tidak ada foto</small>';
            }

            // Set form action
            document.getElementById('editForm').action = '<?= base_url('galeri/update/') ?>' +
                id;
        });
    });

    // Delete modal
    const hapusButtons = document.querySelectorAll('.hapus-btn');
    hapusButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');

            document.getElementById('hapusNama').textContent = nama;
            document.getElementById('hapusForm').action = '<?= base_url('galeri/delete/') ?>' +
                id;
        });
    });

    // Notifikasi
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

// Fungsi untuk menampilkan gambar di modal
function showImage(src, title) {
    document.getElementById('modalImage').src = src;
    document.getElementById('imageModalLabel').textContent = title;
}
</script>

<?= $this->endSection() ?>