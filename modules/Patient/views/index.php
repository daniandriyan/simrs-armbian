<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Data Pasien</h4>
    <button class="btn btn-primary px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addPatientModal">
        <i class="bi bi-person-plus me-2"></i>Pasien Baru
    </button>
</div>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>Pasien berhasil ditambahkan!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Search Box -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3">
        <form action="/patient" method="GET" class="row g-2">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="q" class="form-control border-0 bg-light" 
                           placeholder="Cari nama atau NIK..." 
                           value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-3">
                <input type="date" name="birth_date" class="form-control" 
                       value="<?= htmlspecialchars($_GET['birth_date'] ?? '') ?>"
                       placeholder="Tanggal Lahir">
            </div>
            <div class="col-md-2">
                <select name="gender" class="form-select">
                    <option value="">Semua JK</option>
                    <option value="L" <?= (($_GET['gender'] ?? '') == 'L') ? 'selected' : '' ?>>Laki-Laki</option>
                    <option value="P" <?= (($_GET['gender'] ?? '') == 'P') ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                    <a href="/patient" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Info Search Results -->
<?php if(!empty($_GET['q']) || !empty($_GET['birth_date'])): ?>
<div class="alert alert-info mb-3">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Hasil pencarian:</strong> 
    Menampilkan <?= count($patients) ?> pasien
    <?php if(!empty($_GET['q'])): ?>
        dengan kata kunci "<strong><?= htmlspecialchars($_GET['q']) ?></strong>"
    <?php endif; ?>
    <?php if(!empty($_GET['birth_date'])): ?>
        tanggal lahir <strong><?= date('d/m/Y', strtotime($_GET['birth_date'])) ?></strong>
    <?php endif; ?>
    <a href="/patient" class="btn btn-sm btn-outline-primary ms-2">Lihat Semua</a>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="px-4">No. RM</th>
                    <th>Nama Pasien</th>
                    <th>NIK</th>
                    <th>JK</th>
                    <th>Tgl Lahir</th>
                    <th>No. Telepon</th>
                    <th class="text-end px-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($patients)): ?>
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <h5 class="mt-3 text-muted">
                            <?php if(!empty($_GET['q']) || !empty($_GET['birth_date'])): ?>
                                Tidak ada pasien yang ditemukan.
                            <?php else: ?>
                                Belum ada data pasien.
                            <?php endif; ?>
                        </h5>
                        <p class="text-muted">
                            <?php if(!empty($_GET['q']) || !empty($_GET['birth_date'])): ?>
                                Coba kata kunci pencarian lain atau 
                                <a href="/patient">lihat semua pasien</a>
                            <?php else: ?>
                                Klik tombol "Pasien Baru" untuk menambah pasien pertama
                            <?php endif; ?>
                        </p>
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach($patients as $p): ?>
                    <tr class="<?= isset($p['is_new']) ? 'table-info' : '' ?>">
                        <td class="px-4">
                            <span class="badge bg-primary font-monospace"><?= $p['no_rm'] ?></span>
                        </td>
                        <td>
                            <div class="fw-bold"><?= htmlspecialchars($p['fullname']) ?></div>
                            <?php if(isset($p['visit_count']) && $p['visit_count'] > 0): ?>
                                <small class="text-muted">
                                    <i class="bi bi-clock-history"></i> 
                                    <?= $p['visit_count'] ?>x kunjungan
                                </small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="font-monospace small"><?= $p['nik'] ?></span>
                        </td>
                        <td>
                            <?php if($p['gender'] == 'L'): ?>
                                <span class="badge bg-info">
                                    <i class="bi bi-male"></i> L
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger">
                                    <i class="bi bi-female"></i> P
                                </span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($p['birth_date'])) ?></td>
                        <td>
                            <?php if(!empty($p['phone'])): ?>
                                <a href="https://wa.me/<?= preg_replace('/^0/', '62', $p['phone']) ?>" 
                                   class="text-decoration-none" target="_blank">
                                    <i class="bi bi-whatsapp text-success"></i> 
                                    <?= htmlspecialchars($p['phone']) ?>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end px-4">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="/registration/create?patient_id=<?= $p['id'] ?>" 
                                   class="btn btn-outline-primary" title="Daftar Berobat">
                                    <i class="bi bi-clipboard-plus"></i>
                                </a>
                                <button class="btn btn-outline-secondary" title="Edit" 
                                        onclick="editPatient(<?= $p['id'] ?>)">
                                    <i class="bi bi-pencil"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Pasien -->
<div class="modal fade" id="addPatientModal" tabindex="-1" aria-labelledby="addPatientModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <form action="/patient/store" method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="addPatientModalLabel">
                        <i class="bi bi-person-plus me-2"></i>Registrasi Pasien Baru
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Penting!</strong> Pastikan pasien belum pernah terdaftar sebelumnya.
                        Cari terlebih dahulu dengan NIK atau nama untuk menghindari duplikasi.
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <h6 class="fw-bold text-primary border-bottom pb-2">📋 Informasi Identitas</h6>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Nama Lengkap Pasien <span class="text-danger">*</span></label>
                            <input type="text" name="fullname" class="form-control" placeholder="Input Nama Sesuai Identitas (KTP/KK)" required>
                            <small class="text-muted">Gunakan nama lengkap sesuai identitas resmi</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIK (No. KTP) <span class="text-danger">*</span></label>
                            <input type="text" name="nik" class="form-control" placeholder="16 digit NIK" maxlength="16" pattern="[0-9]{16}" required>
                            <small class="text-muted">Harus 16 digit angka</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">No. Telepon / WA</label>
                            <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
                            <small class="text-muted">Format: 08xxxxxxxxxx</small>
                        </div>
                        
                        <div class="col-12">
                            <h6 class="fw-bold text-primary border-bottom pb-2 mt-4">👤 Informasi Pribadi</h6>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="genderL" value="L" required>
                                    <label class="form-check-label" for="genderL">
                                        <i class="bi bi-male text-primary"></i> Laki-Laki
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="gender" id="genderP" value="P" required>
                                    <label class="form-check-label" for="genderP">
                                        <i class="bi bi-female text-danger"></i> Perempuan
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Lahir <span class="text-danger">*</span></label>
                            <input type="date" name="birth_date" class="form-control" required>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap (Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten)"></textarea>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mt-4 mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Catatan:</strong> Nomor Rekam Medis (No. RM) akan dibuat otomatis setelah data disimpan.
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-2"></i>Simpan Pasien
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editPatient(id) {
    // TODO: Implement edit patient
    alert('Fitur edit pasien akan segera hadir!');
}
</script>

<style>
    .modal-body .form-label {
        margin-bottom: 0.25rem;
    }
    .modal-body small {
        color: #6c757d;
        font-size: 0.75rem;
    }
    .modal-body .form-control:focus,
    .modal-body .form-select:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }
    .border-bottom {
        border-bottom: 2px solid #e9ecef !important;
    }
    .table-info {
        background-color: rgba(13, 202, 240, 0.1);
    }
</style>
