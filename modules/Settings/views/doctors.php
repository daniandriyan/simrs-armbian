<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="fw-bold mb-0">Manajemen Data Dokter</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addDoctorModal">
                <i class="bi bi-plus-lg me-2"></i>Tambah Dokter
            </button>
        </div>
    </div>
</div>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>Data dokter berhasil ditambahkan!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Nama Lengkap</th>
                        <th>Spesialisasi</th>
                        <th>Poliklinik</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach($doctors as $d): 
                    ?>
                    <tr>
                        <td class="ps-4"><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($d['fullname']) ?></strong></td>
                        <td><?= htmlspecialchars($d['specialization'] ?? '-') ?></td>
                        <td><span class="badge bg-info"><?= htmlspecialchars($d['clinic_name'] ?? 'Belum ada poli') ?></span></td>
                        <td class="text-end pe-4">
                            <button class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Dokter -->
<div class="modal fade" id="addDoctorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/settings/doctors/store" method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-person-plus me-2"></i>Tambah Dokter Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap + Gelar</label>
                        <input type="text" name="fullname" class="form-control" placeholder="Contoh: dr. Ahmad Sp.JP" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Spesialisasi / Gelar</label>
                        <input type="text" name="specialization" class="form-control" placeholder="Contoh: Spesialis Jantung dan Pembuluh Darah">
                        <small class="text-muted">Boleh dikosongkan untuk dokter umum</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Poliklinik</label>
                        <select name="clinic_id" class="form-select">
                            <option value="">-- Belum ada poli --</option>
                            <?php
                            $clinics = \App\Core\Config::get('clinics_cache', []);
                            $stmt = $GLOBALS['app']->db->query("SELECT id, name FROM clinics ORDER BY name");
                            foreach($stmt->fetchAll() as $c):
                            ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-2"></i>Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
