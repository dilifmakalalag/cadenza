<?= $this->extend('admin/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Data Testimoni</h5>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
        <i class="bi bi-plus-circle"></i> Tambah Testimoni
    </button>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Data Testimoni</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tambahForm" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama" name="nama" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label for="testimoni" class="form-label">Testimoni <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="testimoni" name="testimoni" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="photo" class="form-label">Foto <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                        <small class="text-muted">Format: JPG, PNG, maksimal 2MB</small>
                        <div id="photoPreview" class="mt-2" style="display: none;">
                            <img id="previewImage" src="#" alt="Preview"
                                style="max-width: 100%; max-height: 150px; border-radius: 4px;">
                        </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="isActive" name="isActive" value="1" checked>
                        <label class="form-check-label" for="isActive">Aktif (tampilkan di website)</label>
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
                <h5 class="modal-title" id="editModalLabel">Edit Data Testimoni</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editNama" class="form-label">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="editNama" name="nama" required maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label for="editTestimoni" class="form-label">Testimoni <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control" id="editTestimoni" name="testimoni" rows="4" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="editPhoto" class="form-label">Foto</label>
                        <input type="file" class="form-control" id="editPhoto" name="photo" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                        <div id="editPhotoPreview" class="mt-2">
                            <small>Foto saat ini:</small><br>
                            <img id="currentPhoto" src="" alt="Current Photo"
                                style="max-width: 100%; max-height: 150px; border-radius: 4px;">
                        </div>
                        <div id="newPhotoPreview" class="mt-2" style="display: none;">
                            <small>Preview foto baru:</small><br>
                            <img id="newPreviewImage" src="#" alt="New Preview"
                                style="max-width: 100%; max-height: 150px; border-radius: 4px;">
                        </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="editIsActive" name="isActive" value="1">
                        <label class="form-check-label" for="editIsActive">Aktif (tampilkan di website)</label>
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
                    <p>Apakah Anda yakin ingin menghapus testimoni ini?</p>
                    <p class="fw-bold" id="hapusNama"></p>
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
                <th>Nama</th>
                <th>Testimoni</th>
                <th>Status</th>
                <th>Dibuat</th>
                <th>Diupdate</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($testimoni)): ?>
            <?php $no = 1; foreach ($testimoni as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php if (!empty($row['photo'])): ?>
                    <img src="<?= base_url($row['photo']) ?>" alt="Foto"
                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%; cursor: pointer;"
                        onclick="showImage('<?= base_url($row['photo']) ?>', '<?= htmlspecialchars($row['nama']) ?>')"
                        onerror="this.src='<?= base_url('assets/images/default-avatar.jpg') ?>'">
                    <?php else: ?>
                    <div style="width: 60px; height: 60px; background-color: #f8f9fa; border-radius: 50%; 
                                display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-person" style="font-size: 24px; color: #6c757d;"></i>
                    </div>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td>
                    <div class="testimoni-preview">
                        <?= nl2br(htmlspecialchars(mb_strimwidth($row['testimoni'], 0, 100, '...'))) ?>
                    </div>
                </td>
                <td>
                    <?php if ($row['isActive'] == 1): ?>
                    <span class="badge bg-success">Aktif</span>
                    <?php else: ?>
                    <span class="badge bg-secondary">Tidak Aktif</span>
                    <?php endif; ?>
                </td>
                <td><?= date('d/m/Y H:i', strtotime($row['createdAt'])) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['updatedAt'])) ?></td>
                <td>
                    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?= $row['id'] ?>"
                        data-bs-toggle="modal" data-bs-target="#editModal">
                        Edit
                    </button>
                    <button type="button"
                        class="btn btn-sm btn-<?= $row['isActive'] == 1 ? 'secondary' : 'success' ?> toggle-btn"
                        data-id="<?= $row['id'] ?>" data-nama="<?= htmlspecialchars($row['nama']) ?>"
                        data-current-status="<?= $row['isActive'] ?>">
                        <?php if ($row['isActive'] == 1): ?>
                        <i class="bi bi-eye-slash" title="Nonaktifkan"></i>
                        <?php else: ?>
                        <i class="bi bi-eye" title="Aktifkan"></i>
                        <?php endif; ?>
                        Aktivasi
                    </button>
                    <button type="button" class="btn btn-sm btn-danger hapus-btn" data-id="<?= $row['id'] ?>"
                        data-nama="<?= htmlspecialchars($row['nama']) ?>" data-bs-toggle="modal"
                        data-bs-target="#hapusModal">
                        Hapus
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="8" class="text-center">Tidak ada data testimoni</td>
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
                <img id="modalImage" src="" alt="Preview" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form Tambah - Preview gambar
    const photoInput = document.getElementById('photo');
    const photoPreview = document.getElementById('photoPreview');
    const previewImage = document.getElementById('previewImage');

    if (photoInput) {
        photoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    photoPreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                photoPreview.style.display = 'none';
            }
        });
    }

    // Form Edit - Preview gambar baru
    const editPhotoInput = document.getElementById('editPhoto');
    const newPhotoPreview = document.getElementById('newPhotoPreview');
    const newPreviewImage = document.getElementById('newPreviewImage');

    if (editPhotoInput) {
        editPhotoInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    newPreviewImage.src = e.target.result;
                    newPhotoPreview.style.display = 'block';
                }
                reader.readAsDataURL(file);
            } else {
                newPhotoPreview.style.display = 'none';
            }
        });
    }

    // Form Tambah submit
    const tambahForm = document.getElementById('tambahForm');
    if (tambahForm) {
        tambahForm.addEventListener('submit', function(e) {
            // Submit form ke route yang benar
            this.action = '<?= base_url("testimoni/store") ?>';
        });
    }

    // Edit modal
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');

            // Fetch data via AJAX (sama seperti galeri/siswa)
            fetch(`<?= base_url('testimoni/edit/') ?>${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                        return;
                    }

                    // Fill form
                    document.getElementById('editNama').value = data.nama;
                    document.getElementById('editTestimoni').value = data.testimoni;
                    document.getElementById('editIsActive').checked = data.isActive == 1;

                    // Show current photo
                    if (data.photo) {
                        document.getElementById('currentPhoto').src =
                            `<?= base_url() ?>${data.photo}`;
                        document.getElementById('editPhotoPreview').style.display = 'block';
                    } else {
                        document.getElementById('editPhotoPreview').style.display = 'none';
                    }

                    // Set form action
                    document.getElementById('editForm').action =
                        `<?= base_url('testimoni/update/') ?>${id}`;
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal mengambil data');
                });
        });
    });

    // Toggle status button
    const toggleButtons = document.querySelectorAll('.toggle-btn');
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const currentStatus = this.getAttribute('data-current-status');

            const action = currentStatus == 1 ? 'menonaktifkan' : 'mengaktifkan';

            if (confirm(`Apakah Anda yakin ingin ${action} testimoni dari ${nama}?`)) {
                // Kirim request POST untuk toggle status
                const formData = new FormData();
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

                fetch(`<?= base_url('testimoni/toggle-status/') ?>${id}`, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('Gagal mengubah status');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan');
                    });
            }
        });
    });

    // Delete modal
    const hapusButtons = document.querySelectorAll('.hapus-btn');
    hapusButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');

            document.getElementById('hapusNama').textContent = nama;
            document.getElementById('hapusForm').action =
                `<?= base_url('testimoni/delete/') ?>${id}`;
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
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>

<style>
.testimoni-preview {
    max-width: 250px;
    max-height: 60px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    /* -webkit-line-clamp: 3; */
    -webkit-box-orient: vertical;
}

.img-fluid {
    max-height: 70vh;
    object-fit: contain;
}

.badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.btn-sm {
    padding: 5px 10px;
    margin: 2px;
}
</style>

<?= $this->endSection() ?>