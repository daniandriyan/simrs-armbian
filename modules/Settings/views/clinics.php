<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="fw-bold mb-0">Manajemen Data Poliklinik</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addClinicModal">
                <i class="bi bi-plus-lg me-2"></i>Tambah Poliklinik
            </button>
        </div>
    </div>
</div>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>Data poliklinik berhasil ditambahkan!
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
                        <th>Kode</th>
                        <th>Nama Poliklinik</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach($clinics as $c): 
                    ?>
                    <tr>
                        <td class="ps-4"><?= $no++ ?></td>
                        <td><span class="badge bg-primary"><?= htmlspecialchars($c['code']) ?></span></td>
                        <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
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

<!-- Modal Tambah Poliklinik -->
<div class="modal fade" id="addClinicModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/settings/clinics/store" method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-building-add me-2"></i>Tambah Poliklinik Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Poliklinik</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Poli Jantung" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode Poli (3 huruf)</label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: JAN" maxlength="3" required>
                        <small class="text-muted">Kode akan otomatis uppercase</small>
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
