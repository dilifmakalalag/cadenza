<?= $this->extend('admin/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Data Nilai</h5>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahModal">
        <i class="ti ti-plus"></i> Tambah Data
    </button>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahModalLabel">Tambah Data Nilai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('nilai/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="idSiswa" class="form-label">Siswa <span class="text-danger">*</span></label>
                                <select class="form-select" id="idSiswa" name="idSiswa" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php foreach($siswa as $s): ?>
                                    <option value="<?= $s['id'] ?>" data-instrument="<?= $s['pilihanInstrumen'] ?>">
                                        <?= $s['namaSiswa'] ?> - <?= $s['pilihanInstrumen'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="idInstruktur" class="form-label">Instruktur <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="idInstruktur" name="idInstruktur" required>
                                    <option value="">Pilih Instruktur</option>
                                    <?php foreach($instruktur as $i): ?>
                                    <option value="<?= $i['id'] ?>">
                                        <?= $i['namaInstruktur'] ?> - <?= $i['bidangKeahlian'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="instrument" class="form-label">Instrument</label>
                                <input type="text" class="form-control" id="instrument" name="instrument"
                                    placeholder="Contoh: Piano, Gitar, Biola">
                            </div>
                            <div class="mb-3">
                                <label for="predikat" class="form-label">Predikat <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="predikat" name="predikat" required>
                                    <option value="">Pilih Predikat</option>
                                    <option value="A">A - Sangat Baik</option>
                                    <option value="B">B - Baik</option>
                                    <option value="C">C - Cukup</option>
                                    <option value="D">D - Kurang</option>
                                    <option value="Sangat Baik">Sangat Baik</option>
                                    <option value="Baik">Baik</option>
                                    <option value="Cukup">Cukup</option>
                                    <option value="Kurang">Kurang</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal Penilaian <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal"
                                    value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="tautan" class="form-label">Tautan (Link)</label>
                                <input type="url" class="form-control" id="tautan" name="tautan"
                                    placeholder="https://example.com">
                            </div>
                            <div class="mb-3">
                                <label for="instruktur" class="form-label">Nama Instruktur (Opsional)</label>
                                <input type="text" class="form-control" id="instruktur" name="instruktur"
                                    placeholder="Nama instruktur (jika berbeda dari pilihan di atas)">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="materi" class="form-label">Materi Pembelajaran <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control" id="materi" name="materi" rows="3" required
                            placeholder="Deskripsi materi yang diajarkan"></textarea>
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
                <h5 class="modal-title" id="editModalLabel">Edit Data Nilai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editIdSiswa" class="form-label">Siswa <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="editIdSiswa" name="idSiswa" required>
                                    <option value="">Pilih Siswa</option>
                                    <?php foreach($siswa as $s): ?>
                                    <option value="<?= $s['id'] ?>">
                                        <?= $s['namaSiswa'] ?> - <?= $s['pilihanInstrumen'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="editIdInstruktur" class="form-label">Instruktur <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="editIdInstruktur" name="idInstruktur" required>
                                    <option value="">Pilih Instruktur</option>
                                    <?php foreach($instruktur as $i): ?>
                                    <option value="<?= $i['id'] ?>">
                                        <?= $i['namaInstruktur'] ?> - <?= $i['bidangKeahlian'] ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="editInstrument" class="form-label">Instrument</label>
                                <input type="text" class="form-control" id="editInstrument" name="instrument">
                            </div>
                            <div class="mb-3">
                                <label for="editPredikat" class="form-label">Predikat <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="editPredikat" name="predikat" required>
                                    <option value="">Pilih Predikat</option>
                                    <option value="A">A - Sangat Baik</option>
                                    <option value="B">B - Baik</option>
                                    <option value="C">C - Cukup</option>
                                    <option value="D">D - Kurang</option>
                                    <option value="Sangat Baik">Sangat Baik</option>
                                    <option value="Baik">Baik</option>
                                    <option value="Cukup">Cukup</option>
                                    <option value="Kurang">Kurang</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editTanggal" class="form-label">Tanggal Penilaian <span
                                        class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="editTanggal" name="tanggal" required>
                            </div>
                            <div class="mb-3">
                                <label for="editTautan" class="form-label">Tautan (Link)</label>
                                <input type="url" class="form-control" id="editTautan" name="tautan">
                            </div>
                            <div class="mb-3">
                                <label for="editInstruktur" class="form-label">Nama Instruktur (Opsional)</label>
                                <input type="text" class="form-control" id="editInstruktur" name="instruktur">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="editMateri" class="form-label">Materi Pembelajaran <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control" id="editMateri" name="materi" rows="3" required></textarea>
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
                    <p>Apakah Anda yakin ingin menghapus data nilai ini?</p>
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
<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Siswa</th>
                <th>Instruktur</th>
                <th>Instrument</th>
                <th>Materi</th>
                <th>Predikat</th>
                <th>Tanggal</th>
                <th>Tautan</th>
                <th>QR</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($nilai)): ?>
            <?php $no = 1; foreach ($nilai as $row): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td>
                    <strong><?= $row['namaSiswa'] ?></strong><br>
                    <small class="text-muted"><?= $row['pilihanInstrumen'] ?></small>
                </td>
                <td><?= $row['namaInstruktur'] ?? '-' ?></td>
                <td><?= $row['instrumen'] ?? '-' ?></td>
                <td>
                    <?php 
                                $materi = $row['materi'];
                                if(strlen($materi) > 50) {
                                    echo '<span title="' . htmlspecialchars($materi) . '">' . substr($materi, 0, 50) . '...</span>';
                                } else {
                                    echo $materi;
                                }
                            ?>
                </td>
                <td>
                    <?php 
                                $predikat = $row['predikat'];
                                $badgeClass = '';
                                switch(strtoupper($predikat)) {
                                    case 'A': case 'SANGAT BAIK': 
                                        $badgeClass = 'bg-success';
                                        break;
                                    case 'B': case 'BAIK': 
                                        $badgeClass = 'bg-primary';
                                        break;
                                    case 'C': case 'CUKUP': 
                                        $badgeClass = 'bg-warning';
                                        break;
                                    case 'D': case 'KURANG': 
                                        $badgeClass = 'bg-danger';
                                        break;
                                    default: 
                                        $badgeClass = 'bg-secondary';
                                }
                            ?>
                    <span class="badge <?= $badgeClass ?>">
                        <?= $predikat ?>
                    </span>
                </td>
                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                <td>
                    <?php if($row['tautan']): ?>
                    <a href="<?= $row['tautan'] ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                        <i class="ti ti-link"></i>
                    </a>
                    <?php else: ?>
                    <span class="text-muted">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=<?= base_url('profile.html?id=') ?><?= $row['firebaseId'] ?>"
                        alt="QR Code" style="cursor: pointer;" class="qr-img"
                        data-student="<?= htmlspecialchars($row['namaSiswa']) ?>">
                    <br>
                    <a href="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= base_url('profile.html?id=') ?><?= $row['firebaseId'] ?>"
                        download="<?= $row['namaSiswa'] ?>.png" class="btn btn-sm btn-info mt-2">
                        <i class="ti ti-download"></i> Unduh
                    </a>
                    <a href="<?= base_url('profile.html?id=') ?><?= $row['firebaseId'] ?>"
                        class="btn btn-sm btn-info mt-2">
                        <i class="ti ti-profile"></i> Lihat
                    </a>
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-warning edit-btn" data-id="<?= $row['id'] ?>"
                        data-id-siswa="<?= $row['idSiswa'] ?>" data-id-instruktur="<?= $row['idInstruktur'] ?>"
                        data-instrument="<?= htmlspecialchars($row['instrument'] ?? '') ?>"
                        data-predikat="<?= htmlspecialchars($row['predikat']) ?>" data-tanggal="<?= $row['tanggal'] ?>"
                        data-tautan="<?= htmlspecialchars($row['tautan'] ?? '') ?>"
                        data-instruktur="<?= htmlspecialchars($row['instruktur'] ?? '') ?>"
                        data-materi="<?= htmlspecialchars($row['materi']) ?>"
                        data-siswa-nama="<?= htmlspecialchars($row['namaSiswa']) ?>" data-bs-toggle="modal"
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
                <td colspan="9" class="text-center">Tidak ada data nilai</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- JavaScript untuk modal -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-fill instrument pada modal tambah
    const siswaSelect = document.getElementById('idSiswa');
    const instrumentInput = document.getElementById('instrument');
    const instrukturSelect = document.getElementById('idInstruktur');
    const instrukturInput = document.getElementById('instruktur');

    if (siswaSelect && instrumentInput) {
        siswaSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const instrument = selectedOption.getAttribute('data-instrument');
            if (instrument && instrumentInput.value === '') {
                instrumentInput.value = instrument;
            }
        });
    }

    if (instrukturSelect && instrukturInput) {
        instrukturSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const instrukturName = selectedOption.text.split(' - ')[0];
            if (instrukturName && instrukturInput.value === '') {
                instrukturInput.value = instrukturName;
            }
        });
    }

    // Set max date to today pada modal tambah
    const tanggalInput = document.getElementById('tanggal');
    if (tanggalInput) {
        const today = new Date().toISOString().split('T')[0];
        tanggalInput.max = today;
    }

    // Edit modal
    const editButtons = document.querySelectorAll('.edit-btn');
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const idSiswa = this.getAttribute('data-id-siswa');
            const idInstruktur = this.getAttribute('data-id-instruktur');
            const instrument = this.getAttribute('data-instrument');
            const predikat = this.getAttribute('data-predikat');
            const tanggal = this.getAttribute('data-tanggal');
            const tautan = this.getAttribute('data-tautan');
            const instruktur = this.getAttribute('data-instruktur');
            const materi = this.getAttribute('data-materi');
            const siswaNama = this.getAttribute('data-siswa-nama');

            document.getElementById('editIdSiswa').value = idSiswa;
            document.getElementById('editIdInstruktur').value = idInstruktur;
            document.getElementById('editInstrument').value = instrument;
            document.getElementById('editPredikat').value = predikat;
            document.getElementById('editTanggal').value = tanggal;
            document.getElementById('editTautan').value = tautan;
            document.getElementById('editInstruktur').value = instruktur;
            document.getElementById('editMateri').value = materi;

            // Set action form
            document.getElementById('editForm').action = '<?= base_url('nilai/update/') ?>' +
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
            document.getElementById('hapusForm').action = '<?= base_url('nilai/delete/') ?>' +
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