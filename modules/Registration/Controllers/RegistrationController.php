<?php
declare(strict_types=1);

namespace Modules\Registration\Controllers;

use App\Core\BaseController;

class RegistrationController extends BaseController
{
    public function index(): string
    {
        $sql = "SELECT r.*, p.fullname as patient_name, p.no_rm, c.name as clinic_name, d.fullname as doctor_name 
                FROM registrations r 
                JOIN patients p ON r.patient_id = p.id
                JOIN clinics c ON r.clinic_id = c.id
                JOIN doctors d ON r.doctor_id = d.id
                WHERE r.registration_date = CURDATE()
                ORDER BY r.no_reg ASC";
        return $this->render('Registration', 'index', [
            'title' => 'Antrian Registrasi',
            'registrations' => $this->db->query($sql)->fetchAll()
        ]);
    }

    public function create(): string
    {
        // Get all patients with visit count
        $stmt = $this->db->query("
            SELECT p.*, 
                   (SELECT COUNT(*) FROM registrations r WHERE r.patient_id = p.id) as visit_count
            FROM patients p 
            ORDER BY p.fullname ASC
        ");
        $patients = $stmt->fetchAll();
        
        $clinics = $this->db->query("SELECT * FROM clinics ORDER BY name ASC")->fetchAll();
        $doctors = $this->db->query("SELECT d.*, c.name as clinic_name FROM doctors d JOIN clinics c ON d.clinic_id = c.id ORDER BY c.name, d.fullname")->fetchAll();

        return $this->render('Registration', 'create', [
            'title' => 'Pendaftaran Layanan',
            'patients' => $patients,
            'clinics' => $clinics,
            'doctors' => $doctors
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /registration/create');
            exit;
        }

        $patient_id = $_POST['patient_id'] ?? '';
        $clinic_id = $_POST['clinic_id'] ?? '';
        $doctor_id = $_POST['doctor_id'] ?? '';

        // Generate no_reg (auto increment by DB logic)
        // Format no_rawat: R-YYMMDD-XXXX (max 15 chars)
        $datePart = date('ymd');
        $stmt = $this->db->query("SELECT MAX(no_reg) as max_reg FROM registrations WHERE registration_date = CURDATE()");
        $row = $stmt->fetch();
        $next_reg = $row['max_reg'] ? intval($row['max_reg']) + 1 : 1;
        $no_rawat = 'R-' . $datePart . '-' . str_pad((string)$next_reg, 4, '0', STR_PAD_LEFT);

        // Insert registration
        $sql = "INSERT INTO registrations (no_rawat, no_reg, patient_id, clinic_id, doctor_id, registration_date, status) 
                VALUES (:no_rawat, :no_reg, :patient_id, :clinic_id, :doctor_id, CURDATE(), 'Antri')";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':no_rawat' => $no_rawat,
            ':no_reg' => $next_reg,
            ':patient_id' => $patient_id,
            ':clinic_id' => $clinic_id,
            ':doctor_id' => $doctor_id
        ]);

        header('Location: /registration?success=1');
        exit;
    }
}
