<div class="row mb-4">
    <div class="col-12">
        <a href="/emr" class="btn btn-outline-secondary mb-3">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
        <h3 class="fw-bold">Input Pemeriksaan Medis (SOAP)</h3>
    </div>
</div>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>Data pemeriksaan berhasil disimpan!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Informasi Pasien -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Informasi Pasien</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td width="120">Nama</td>
                        <td>: <strong><?= htmlspecialchars($registration['patient_name']) ?></strong></td>
                    </tr>
                    <tr>
                        <td>No. RM</td>
                        <td>: <span class="badge bg-info"><?= htmlspecialchars($registration['no_rm']) ?></span></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr>
                        <td width="120">No. Rawat</td>
                        <td>: <span class="badge bg-primary"><?= htmlspecialchars($registration['no_rawat']) ?></span></td>
                    </tr>
                    <tr>
                        <td>Poli / Dokter</td>
                        <td>: <?= htmlspecialchars($registration['clinic_name']) ?> / <?= htmlspecialchars($registration['doctor_name']) ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Medis -->
<?php if(!empty($medicalHistory)): ?>
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Pemeriksaan Sebelumnya</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No. Rawat</th>
                        <th>Keluhan Utama (Subjective)</th>
                        <th>Diagnosa (Assessment)</th>
                        <th>Tindakan (Plan)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($medicalHistory as $h): ?>
                    <tr>
                        <td><?= date('d/m/Y H:i', strtotime($h['registration_date'])) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($h['no_rawat']) ?></span></td>
                        <td><?= nl2br(htmlspecialchars($h['subjective'])) ?></td>
                        <td><strong><?= nl2br(htmlspecialchars($h['assessment'])) ?></strong></td>
                        <td><?= nl2br(htmlspecialchars($h['plan'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Form SOAP -->
<form action="/emr/store" method="POST">
    <input type="hidden" name="registration_id" value="<?= $registration['id'] ?>">
    
    <div class="row">
        <!-- Kolom Kiri: SOAP -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold text-primary mb-0">SOAP Pasien</h5>
                </div>
                <div class="card-body p-4">
                    
                    <!-- Tanda Vital -->
                    <h6 class="fw-bold mb-3 text-muted">Tanda Vital</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Tekanan Darah (mmHg)</label>
                            <input type="text" name="bp" class="form-control" placeholder="120/80" value="<?= htmlspecialchars($_GET['bp'] ?? '') ?>">
                            <small class="text-muted">Contoh: 120/80</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Suhu Tubuh (°C)</label>
                            <input type="number" step="0.1" name="temp" class="form-control" placeholder="36.5" value="<?= htmlspecialchars($_GET['temp'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Berat Badan (kg)</label>
                            <input type="number" name="weight" class="form-control" placeholder="70" value="<?= htmlspecialchars($_GET['weight'] ?? '') ?>">
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- S - Subjective -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-primary">
                            <span class="badge bg-primary me-2">S</span>
                            Subjective (Keluhan)
                        </label>
                        <textarea name="subjective" class="form-control" rows="3" placeholder="Apa yang dirasakan pasien? Keluhan utama, riwayat penyakit sekarang..." required></textarea>
                    </div>

                    <!-- O - Objective -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-success">
                            <span class="badge bg-success me-2">O</span>
                            Objective (Pemeriksaan)
                        </label>
                        <textarea name="objective" class="form-control" rows="3" placeholder="Hasil pemeriksaan fisik, tanda vital, hasil laboratorium..."></textarea>
                    </div>

                    <!-- A - Assessment -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-danger">
                            <span class="badge bg-danger me-2">A</span>
                            Assessment (Diagnosa)
                        </label>
                        <textarea name="assessment" class="form-control" rows="2" placeholder="Diagnosa medis (ICD-10)..." required></textarea>
                    </div>

                    <!-- P - Plan -->
                    <div class="mb-4">
                        <label class="form-label fw-bold text-info">
                            <span class="badge bg-info me-2">P</span>
                            Plan (Rencana)
                        </label>
                        <textarea name="plan" class="form-control" rows="3" placeholder="Rencana tindakan, terapi, edukasi pasien..." required></textarea>
                    </div>

                </div>
            </div>
        </div>

        <!-- Kolom Kanan: E-Resep -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="fw-bold mb-0"><i class="bi bi-capsule me-2"></i>E-Resep Obat</h5>
                </div>
                <div class="card-body p-4">
                    
                    <div id="medicine-list">
                        <div class="medicine-item mb-3 p-3 border rounded bg-light">
                            <label class="form-label small fw-bold">Pilih Obat</label>
                            <select name="medicines[0][medicine_id]" class="form-select form-select-sm mb-2" onchange="updateStock(this)">
                                <option value="">-- Pilih Obat --</option>
                                <?php foreach($medicines as $m): ?>
                                <option value="<?= $m['id'] ?>" data-stock="<?= $m['stock'] ?>">
                                    <?= htmlspecialchars($m['name']) ?> (Stok: <?= $m['stock'] ?>)
                                </option>
                                <?php endforeach; ?>
                            </select>
                            
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" name="medicines[0][qty]" class="form-control form-control-sm" placeholder="Jumlah" min="1" max="100">
                                </div>
                                <div class="col-6">
                                    <input type="text" name="medicines[0][instruction]" class="form-control form-control-sm" placeholder="Aturan pakai" value="3x1 sehari">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-3" onclick="addMedicine()">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Obat
                    </button>

                    <hr>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save me-2"></i>Simpan Pemeriksaan
                        </button>
                        <a href="/emr" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-2"></i>Batal
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</form>

<script>
let medicineCount = 1;

function addMedicine() {
    const container = document.getElementById('medicine-list');
    const newItem = document.createElement('div');
    newItem.className = 'medicine-item mb-3 p-3 border rounded bg-light';
    newItem.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label small fw-bold mb-0">Pilih Obat</label>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeMedicine(this)">
                <i class="bi bi-trash"></i>
            </button>
        </div>
        <select name="medicines[${medicineCount}][medicine_id]" class="form-select form-select-sm mb-2" onchange="updateStock(this)">
            <option value="">-- Pilih Obat --</option>
            <?php foreach($medicines as $m): ?>
            <option value="<?= $m['id'] ?>" data-stock="<?= $m['stock'] ?>">
                <?= htmlspecialchars($m['name']) ?> (Stok: <?= $m['stock'] ?>)
            </option>
            <?php endforeach; ?>
        </select>
        <div class="row g-2">
            <div class="col-6">
                <input type="number" name="medicines[${medicineCount}][qty]" class="form-control form-control-sm" placeholder="Jumlah" min="1" max="100">
            </div>
            <div class="col-6">
                <input type="text" name="medicines[${medicineCount}][instruction]" class="form-control form-control-sm" placeholder="Aturan pakai" value="3x1 sehari">
            </div>
        </div>
    `;
    container.appendChild(newItem);
    medicineCount++;
}

function removeMedicine(btn) {
    btn.closest('.medicine-item').remove();
}

function updateStock(select) {
    const option = select.options[select.selectedIndex];
    const stock = option.getAttribute('data-stock');
    if (stock) {
        const qtyInput = select.closest('.medicine-item').querySelector('input[type="number"]');
        qtyInput.max = stock;
        qtyInput.placeholder = 'Max: ' + stock;
    }
}
</script>
