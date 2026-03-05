<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 border-bottom border-light">
                <h5 class="fw-bold mb-0 text-primary">Pendaftaran Layanan Poliklinik</h5>
            </div>
            <div class="card-body p-4">
                <form action="/registration/store" method="POST">
                    
                    <!-- Pasien Section -->
                    <div class="mb-4">
                        <label class="form-label small fw-bold mb-2">
                            <i class="bi bi-person-badge me-2 text-primary"></i>Pilih Pasien
                        </label>
                        
                        <!-- Search Box -->
                        <div class="input-group mb-3">
                            <span class="input-group-text bg-light border-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" 
                                   id="patientSearch" 
                                   class="form-control border-0 bg-light" 
                                   placeholder="Ketik nama atau No. RM untuk mencari pasien..."
                                   autocomplete="off">
                            <button class="btn btn-primary" type="button" onclick="searchPatient()">
                                <i class="bi bi-search me-1"></i>Cari
                            </button>
                        </div>
                        
                        <!-- Selected Patient Info -->
                        <div id="selectedPatientInfo" class="alert alert-success d-none">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                                <div>
                                    <strong id="selectedPatientName" class="d-block"></strong>
                                    <small id="selectedPatientDetail" class="text-muted"></small>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="clearPatient()">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Hidden Input for Patient ID -->
                        <input type="hidden" name="patient_id" id="patient_id" required>
                        
                        <!-- Search Results -->
                        <div id="patientSearchResults" class="list-group d-none">
                            <!-- Results will be populated here -->
                        </div>
                        
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Cari pasien berdasarkan nama atau No. Rekam Medis. 
                            Jika tidak ditemukan, <a href="/patient?from=registration">daftarkan pasien baru</a>.
                        </small>
                    </div>

                    <hr class="my-4">

                    <!-- Poliklinik & Dokter -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">
                                <i class="bi bi-building me-2 text-primary"></i>Unit Poliklinik
                            </label>
                            <select name="clinic_id" id="clinic_id" class="form-select" required onchange="filterDoctors()">
                                <option value="">-- Pilih Poliklinik --</option>
                                <?php foreach($clinics as $c): ?>
                                    <option value="<?= $c['id'] ?>" data-code="<?= $c['code'] ?>"><?= $c['name'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">
                                <i class="bi bi-person-workspace me-2 text-primary"></i>Dokter Spesialis
                            </label>
                            <select name="doctor_id" id="doctor_id" class="form-select" required>
                                <option value="">-- Pilih Poliklinik Terlebih Dahulu --</option>
                            </select>
                            <small class="text-muted" id="doctorHelp">Pilih poli untuk melihat dokter yang tersedia</small>
                        </div>
                    </div>

                    <!-- Info Summary -->
                    <div class="alert alert-info mt-4 mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Catatan:</strong> Pastikan data pasien sudah benar sebelum melakukan registrasi.
                        Nomor antrian akan dibuat otomatis setelah registrasi berhasil.
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="/registration" class="btn btn-light border px-4">
                            <i class="bi bi-x-lg me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-5 shadow-sm" id="submitBtn" disabled>
                            <i class="bi bi-check-lg me-2"></i>Proses Registrasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Patient Detail -->
<div class="modal fade" id="patientDetailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-person-badge me-2"></i>Detail Pasien
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td width="120">No. RM</td>
                        <td>: <strong id="modal_no_rm"></strong></td>
                    </tr>
                    <tr>
                        <td>Nama Lengkap</td>
                        <td>: <span id="modal_fullname"></span></td>
                    </tr>
                    <tr>
                        <td>NIK</td>
                        <td>: <span id="modal_nik"></span></td>
                    </tr>
                    <tr>
                        <td>Jenis Kelamin</td>
                        <td>: <span id="modal_gender"></span></td>
                    </tr>
                    <tr>
                        <td>Tanggal Lahir</td>
                        <td>: <span id="modal_birth_date"></span></td>
                    </tr>
                    <tr>
                        <td>No. Telepon</td>
                        <td>: <span id="modal_phone"></span></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>: <span id="modal_address"></span></td>
                    </tr>
                    <tr>
                        <td>Jumlah Kunjungan</td>
                        <td>: <strong id="modal_visit_count" class="text-primary"></strong> kali</td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="confirmSelectPatient()">
                    <i class="bi bi-check-lg me-2"></i>Pilih Pasien Ini
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let allPatients = <?= json_encode($patients) ?>;
let selectedPatient = null;
let doctors = <?= json_encode($doctors) ?>;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Check if patient_id from URL (redirect from patient page)
    const urlParams = new URLSearchParams(window.location.search);
    const patientId = urlParams.get('patient_id');
    if (patientId) {
        const patient = allPatients.find(p => p.id == patientId);
        if (patient) {
            selectPatient(patient);
        }
    }
});

// Search patient function
function searchPatient() {
    const query = document.getElementById('patientSearch').value.toLowerCase().trim();
    const resultsDiv = document.getElementById('patientSearchResults');
    
    if (query.length < 2) {
        resultsDiv.classList.add('d-none');
        return;
    }
    
    // Filter patients
    const filtered = allPatients.filter(p => 
        p.fullname.toLowerCase().includes(query) || 
        p.no_rm.toLowerCase().includes(query) ||
        p.nik.includes(query)
    );
    
    if (filtered.length === 0) {
        resultsDiv.innerHTML = `
            <div class="list-group-item text-center text-muted py-4">
                <i class="bi bi-inbox display-6"></i>
                <p class="mb-0 mt-2">Pasien tidak ditemukan</p>
                <small>Daftarkan pasien baru jika belum pernah berobat</small>
            </div>
        `;
        resultsDiv.classList.remove('d-none');
        return;
    }
    
    // Display results
    let html = '';
    filtered.forEach(p => {
        const genderIcon = p.gender === 'L' ? '♂' : '♀';
        const genderClass = p.gender === 'L' ? 'text-info' : 'text-danger';
        html += `
            <button type="button" class="list-group-item list-group-item-action py-3" onclick="showPatientDetail(${p.id})">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">
                            <span class="badge bg-primary me-2 font-monospace">${p.no_rm}</span>
                            ${p.fullname}
                        </div>
                        <small class="text-muted">
                            <span class="${genderClass}">${genderIcon}</span> 
                            ${p.birth_date} • ${p.nik}
                        </small>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-info">${p.visit_count || 0}x kunjungan</span>
                    </div>
                </div>
            </button>
        `;
    });
    
    resultsDiv.innerHTML = html;
    resultsDiv.classList.remove('d-none');
}

// Show patient detail modal
function showPatientDetail(patientId) {
    const patient = allPatients.find(p => p.id == patientId);
    if (!patient) return;
    
    document.getElementById('modal_no_rm').textContent = patient.no_rm;
    document.getElementById('modal_fullname').textContent = patient.fullname;
    document.getElementById('modal_nik').textContent = patient.nik;
    document.getElementById('modal_gender').textContent = patient.gender === 'L' ? 'Laki-Laki' : 'Perempuan';
    document.getElementById('modal_birth_date').textContent = patient.birth_date;
    document.getElementById('modal_phone').textContent = patient.phone || '-';
    document.getElementById('modal_address').textContent = patient.address || '-';
    document.getElementById('modal_visit_count').textContent = patient.visit_count || 0;
    
    selectedPatient = patient;
    
    const modal = new bootstrap.Modal(document.getElementById('patientDetailModal'));
    modal.show();
}

// Confirm patient selection
function confirmSelectPatient() {
    if (!selectedPatient) return;
    
    document.getElementById('patient_id').value = selectedPatient.id;
    document.getElementById('selectedPatientName').textContent = `[${selectedPatient.no_rm}] ${selectedPatient.fullname}`;
    document.getElementById('selectedPatientDetail').textContent = 
        `${selectedPatient.gender === 'L' ? 'Laki-Laki' : 'Perempuan'} • ${selectedPatient.birth_date}`;
    
    document.getElementById('selectedPatientInfo').classList.remove('d-none');
    document.getElementById('patientSearchResults').classList.add('d-none');
    document.getElementById('patientSearch').value = '';
    
    // Enable submit button
    document.getElementById('submitBtn').disabled = false;
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('patientDetailModal'));
    modal.hide();
}

// Clear patient selection
function clearPatient() {
    selectedPatient = null;
    document.getElementById('patient_id').value = '';
    document.getElementById('selectedPatientInfo').classList.add('d-none');
    document.getElementById('patientSearchResults').classList.add('d-none');
    document.getElementById('submitBtn').disabled = true;
}

// Filter doctors by clinic
function filterDoctors() {
    const clinicId = document.getElementById('clinic_id').value;
    const doctorSelect = document.getElementById('doctor_id');
    
    if (!clinicId) {
        doctorSelect.innerHTML = '<option value="">-- Pilih Poliklinik Terlebih Dahulu --</option>';
        document.getElementById('doctorHelp').textContent = 'Pilih poli untuk melihat dokter yang tersedia';
        return;
    }
    
    const filteredDoctors = doctors.filter(d => d.clinic_id == clinicId);
    
    if (filteredDoctors.length === 0) {
        doctorSelect.innerHTML = '<option value="">-- Tidak ada dokter di poli ini --</option>';
        document.getElementById('doctorHelp').textContent = 'Belum ada dokter yang terdaftar di poliklinik ini';
    } else {
        let html = '<option value="">-- Pilih Dokter --</option>';
        filteredDoctors.forEach(d => {
            html += `<option value="${d.id}">${d.fullname} (${d.clinic_name})</option>`;
        });
        doctorSelect.innerHTML = html;
        document.getElementById('doctorHelp').textContent = `${filteredDoctors.length} dokter tersedia`;
    }
}

// Handle Enter key on search
document.getElementById('patientSearch')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        searchPatient();
    }
});

// Close search results when clicking outside
document.addEventListener('click', function(e) {
    const searchBox = document.getElementById('patientSearch');
    const resultsDiv = document.getElementById('patientSearchResults');
    if (searchBox && !searchBox.contains(e.target) && !resultsDiv.contains(e.target)) {
        resultsDiv.classList.add('d-none');
    }
});
</script>

<style>
    .list-group-item:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }
    .badge.font-monospace {
        font-family: 'Courier New', monospace;
    }
</style>
