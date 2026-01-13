<?= $this->extend('admin/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Data Instruktur</h5>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
        <i class="bi bi-plus-circle"></i> Tambah Data
    </button>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Data Instruktur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('instruktur/store') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="namaInstruktur" class="form-label">Nama Instruktur <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="namaInstruktur" name="namaInstruktur"
                                    required>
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
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="pendidikan" class="form-label">Pendidikan</label>
                                <input type="text" class="form-control" id="pendidikan" name="pendidikan">
                            </div>
                            <div class="mb-3">
                                <label for="sertifikasi" class="form-label">Sertifikasi</label>
                                <textarea class="form-control" id="sertifikasi" name="sertifikasi" rows="2"
                                    placeholder="Pisahkan dengan koma jika lebih dari satu"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="noTelepon" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" id="noTelepon" name="noTelepon"
                                    placeholder="0812xxxxxxxx">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="nama@example.com">
                            </div>
                            <div class="mb-3">
                                <label for="bidangKeahlian" class="form-label">Bidang Keahlian</label>
                                <input type="text" class="form-control" id="bidangKeahlian" name="bidangKeahlian"
                                    placeholder="Contoh: Piano, Gitar, Vokal">
                            </div>
                            <div class="mb-3">
                                <label for="pengalaman" class="form-label">Pengalaman (tahun)</label>
                                <input type="number" class="form-control" id="pengalaman" name="pengalaman" min="0"
                                    max="50" step="1" value="0">
                            </div>
                            <div class="mb-3">
                                <label for="tanggalBergabung" class="form-label">Tanggal Bergabung</label>
                                <input type="date" class="form-control" id="tanggalBergabung" name="tanggalBergabung">
                            </div>
                            <div class="mb-3">
                                <label for="pasFoto" class="form-label">Pas Foto</label>
                                <input type="file" class="form-control" id="pasFoto" name="pasFoto" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG, maksimal 2MB</small>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="statusAktif" name="statusAktif"
                                        value="1" checked>
                                    <label class="form-check-label" for="statusAktif">Status Aktif</label>
                                </div>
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
                <h5 class="modal-title" id="editModalLabel">Edit Data Instruktur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" id="editId" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editNamaInstruktur" class="form-label">Nama Instruktur <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="editNamaInstruktur" name="namaInstruktur"
                                    required>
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
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="editPendidikan" class="form-label">Pendidikan</label>
                                <input type="text" class="form-control" id="editPendidikan" name="pendidikan">
                            </div>
                            <div class="mb-3">
                                <label for="editSertifikasi" class="form-label">Sertifikasi</label>
                                <textarea class="form-control" id="editSertifikasi" name="sertifikasi"
                                    rows="2"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editAlamat" class="form-label">Alamat</label>
                                <textarea class="form-control" id="editAlamat" name="alamat" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="editNoTelepon" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" id="editNoTelepon" name="noTelepon">
                            </div>
                            <div class="mb-3">
                                <label for="editEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="editEmail" name="email">
                            </div>
                            <div class="mb-3">
                                <label for="editBidangKeahlian" class="form-label">Bidang Keahlian</label>
                                <input type="text" class="form-control" id="editBidangKeahlian" name="bidangKeahlian">
                            </div>
                            <div class="mb-3">
                                <label for="editPengalaman" class="form-label">Pengalaman (tahun)</label>
                                <input type="number" class="form-control" id="editPengalaman" name="pengalaman" min="0"
                                    step="1" value="0">
                            </div>
                            <div class="mb-3">
                                <label for="editTanggalBergabung" class="form-label">Tanggal Bergabung</label>
                                <input type="date" class="form-control" id="editTanggalBergabung"
                                    name="tanggalBergabung">
                            </div>
                            <div class="mb-3">
                                <label for="editPasFoto" class="form-label">Pas Foto</label>
                                <input type="file" class="form-control" id="editPasFoto" name="pasFoto"
                                    accept="image/*">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah foto</small>
                                <div id="currentFoto" class="mt-2"></div>
                            </div>
                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" class="form-check-input" id="editStatusAktif"
                                        name="statusAktif" value="1">
                                    <label class="form-check-label" for="editStatusAktif">Status Aktif</label>
                                </div>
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
                <input type="hidden" id="hapusId" name="id">
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data instruktur ini?</p>
                    <p class="fw-bold" id="hapusNamaInstruktur"></p>
                    <p class="text-danger"><small>Foto yang terkait juga akan dihapus</small></p>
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
                <th>Nama Instruktur</th>
                <th>Tempat/Tgl Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Pendidikan</th>
                <th>Bidang Keahlian</th>
                <th>Pengalaman</th>
                <th>Tanggal Bergabung</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($instruktur)): ?>
            <?php $no = 1; foreach ($instruktur as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <?php if (!empty($row['pasFoto'])): ?>
                    <img src="<?= base_url('uploads/instruktur/' . $row['pasFoto']) ?>" alt="Foto"
                        style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;"
                        onerror="this.src='<?= base_url('assets/images/default-avatar.jpg') ?>'">
                    <?php else: ?>
                    <div
                        style="width: 50px; height: 50px; background-color: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-person" style="font-size: 24px; color: #6c757d;"></i>
                    </div>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['namaInstruktur']) ?></td>
                <td>
                    <?= !empty($row['tempatLahir']) ? htmlspecialchars($row['tempatLahir']) : '-' ?><?= !empty($row['tanggalLahir']) ? ', ' . date('d/m/Y', strtotime($row['tanggalLahir'])) : '' ?>
                </td>
                <td>
                    <?php 
                    if ($row['jenisKelamin'] == 'L') {
                        echo '<span class="badge bg-primary">Laki-laki</span>';
                    } elseif ($row['jenisKelamin'] == 'P') {
                        echo '<span class="badge bg-pink" style="background-color: #e83e8c; color: white;">Perempuan</span>';
                    } else {
                        echo '<span class="badge bg-secondary">-</span>';
                    }
                    ?>
                </td>
                <td><?= !empty($row['pendidikan']) ? htmlspecialchars($row['pendidikan']) : '-' ?></td>
                <td><?= !empty($row['bidangKeahlian']) ? htmlspecialchars($row['bidangKeahlian']) : '-' ?></td>
                <td><?= !empty($row['pengalaman']) ? $row['pengalaman'] . ' tahun' : '0 tahun' ?></td>
                <td><?= !empty($row['tanggalBergabung']) ? date('d/m/Y', strtotime($row['tanggalBergabung'])) : '-' ?>
                </td>
                <td>
                    <?php if ($row['statusAktif'] == 1): ?>
                    <span class="badge bg-success">Aktif</span>
                    <?php else: ?>
                    <span class="badge bg-secondary">Tidak Aktif</span>
                    <?php endif; ?>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?= $row['id'] ?>"
                        data-bs-toggle="modal" data-bs-target="#editModal">
                        Edit
                    </button>
                    <button type="button" class="btn btn-sm btn-danger hapus-btn" data-id="<?= $row['id'] ?>"
                        data-nama="<?= htmlspecialchars($row['namaInstruktur']) ?>" data-bs-toggle="modal"
                        data-bs-target="#hapusModal">
                        Hapus
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="11" class="text-center">Tidak ada data instruktur</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- JavaScript untuk modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit modal
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');

            // Ambil data dari baris tabel
            const row = this.closest('tr');
            const cells = row.querySelectorAll('td');

            // Isi form dengan data dari baris tabel atau fetch dari API
            document.getElementById('editId').value = id;
            document.getElementById('editNamaInstruktur').value = cells[2].textContent;
            document.getElementById('editTempatLahir').value = cells[3].textContent.split(',')[
                0] || '';

            // Parse tanggal lahir
            const tglLahirText = cells[3].textContent.split(',')[1];
            if (tglLahirText) {
                const tglParts = tglLahirText.trim().split('/');
                if (tglParts.length === 3) {
                    document.getElementById('editTanggalLahir').value =
                        `${tglParts[2]}-${tglParts[1].padStart(2, '0')}-${tglParts[0].padStart(2, '0')}`;
                }
            }

            // Set jenis kelamin
            const jenisKelaminBadge = cells[4].querySelector('.badge');
            if (jenisKelaminBadge) {
                if (jenisKelaminBadge.textContent.includes('Laki')) {
                    document.getElementById('editJenisKelamin').value = 'L';
                } else if (jenisKelaminBadge.textContent.includes('Perempuan')) {
                    document.getElementById('editJenisKelamin').value = 'P';
                }
            }

            document.getElementById('editPendidikan').value = cells[5].textContent !== '-' ?
                cells[5].textContent : '';
            document.getElementById('editBidangKeahlian').value = cells[6].textContent !== '-' ?
                cells[6].textContent : '';

            // Parse pengalaman
            const pengalamanText = cells[7].textContent;
            const pengalaman = pengalamanText.replace(' tahun', '');
            document.getElementById('editPengalaman').value = pengalaman || 0;

            // Parse tanggal bergabung
            const tglBergabungText = cells[8].textContent;
            if (tglBergabungText !== '-') {
                const tglParts = tglBergabungText.split('/');
                if (tglParts.length === 3) {
                    document.getElementById('editTanggalBergabung').value =
                        `${tglParts[2]}-${tglParts[1].padStart(2, '0')}-${tglParts[0].padStart(2, '0')}`;
                }
            }

            // Set status aktif
            const statusBadge = cells[9].querySelector('.badge');
            if (statusBadge && statusBadge.textContent === 'Aktif') {
                document.getElementById('editStatusAktif').checked = true;
            } else {
                document.getElementById('editStatusAktif').checked = false;
            }

            // Tampilkan foto saat ini
            const currentFotoDiv = document.getElementById('currentFoto');
            const fotoImg = cells[1].querySelector('img');
            if (fotoImg && fotoImg.src.includes('uploads/instruktur/')) {
                const fotoName = fotoImg.src.split('uploads/instruktur/')[1];
                currentFotoDiv.innerHTML = `<small>Foto saat ini:</small><br>
                                          <img src="${fotoImg.src}" alt="Current Foto" 
                                          style="width: 100px; height: 100px; object-fit: cover; border-radius: 5px;" class="mt-1"
                                          onerror="this.src='<?= base_url('assets/images/default-avatar.jpg') ?>'">`;
                // Set hidden input untuk nama foto lama
                if (!document.getElementById('oldPasFoto')) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.id = 'oldPasFoto';
                    input.name = 'oldPasFoto';
                    input.value = fotoName;
                    document.getElementById('editForm').appendChild(input);
                } else {
                    document.getElementById('oldPasFoto').value = fotoName;
                }
            } else {
                currentFotoDiv.innerHTML = '<small class="text-muted">Tidak ada foto</small>';
                // Hapus hidden input jika ada
                const oldInput = document.getElementById('oldPasFoto');
                if (oldInput) oldInput.remove();
            }

            // Set action form
            document.getElementById('editForm').action =
                '<?= base_url('instruktur/update/') ?>' + id;
        });
    });

    // Hapus modal
    const hapusButtons = document.querySelectorAll('.hapus-btn');
    hapusButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');

            document.getElementById('hapusId').value = id;
            document.getElementById('hapusNamaInstruktur').textContent = nama;
            document.getElementById('hapusForm').action =
                '<?= base_url('instruktur/delete/') ?>' + id;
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