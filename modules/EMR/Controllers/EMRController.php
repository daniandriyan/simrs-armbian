<?php
declare(strict_types=1);

namespace Modules\EMR\Controllers;

use App\Core\BaseController;

class EMRController extends BaseController
{
    public function index(): string
    {
        $sql = "SELECT r.*, p.fullname as patient_name, p.no_rm, c.name as clinic_name 
                FROM registrations r 
                JOIN patients p ON r.patient_id = p.id
                JOIN clinics c ON r.clinic_id = c.id
                WHERE r.status != 'Selesai' AND r.registration_date = CURDATE()
                ORDER BY r.no_reg ASC";
        return $this->render('EMR', 'index', [
            'title' => 'Pemeriksaan Medis',
            'patients' => $this->db->query($sql)->fetchAll()
        ]);
    }

    public function examine(int $id): string
    {
        // Get patient & registration info
        $stmt = $this->db->prepare("
            SELECT r.*, p.fullname as patient_name, p.no_rm, c.name as clinic_name, d.fullname as doctor_name 
            FROM registrations r 
            JOIN patients p ON r.patient_id = p.id
            JOIN clinics c ON r.clinic_id = c.id
            JOIN doctors d ON r.doctor_id = d.id
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        $registration = $stmt->fetch();

        // Get medicines
        $medicines = $this->db->query("SELECT * FROM medicines WHERE stock > 0 ORDER BY name ASC")->fetchAll();

        // Get medical history for this patient
        $history = $this->db->prepare("
            SELECT mr.*, r.registration_date, r.no_rawat
            FROM medical_records mr
            JOIN registrations r ON mr.registration_id = r.id
            WHERE r.patient_id = ?
            ORDER BY mr.id DESC
            LIMIT 10
        ");
        $history->execute([$registration['patient_id']]);
        $medicalHistory = $history->fetchAll();

        return $this->render('EMR', 'examine', [
            'title' => 'Pemeriksaan Medis',
            'registration' => $registration,
            'medicines' => $medicines,
            'medicalHistory' => $medicalHistory
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /emr');
            exit;
        }

        $registration_id = $_POST['registration_id'] ?? '';
        $bp = $_POST['bp'] ?? '';
        $temp = $_POST['temp'] ?? '';
        $weight = $_POST['weight'] ?? '';
        $subjective = $_POST['subjective'] ?? '';
        $objective = $_POST['objective'] ?? '';
        $assessment = $_POST['assessment'] ?? '';
        $plan = $_POST['plan'] ?? '';
        $medicines = $_POST['medicines'] ?? [];

        // Insert medical record
        $sql = "INSERT INTO medical_records
                (registration_id, bp, temp, weight, subjective, objective, assessment, plan)
                VALUES (:registration_id, :bp, :temp, :weight, :subjective, :objective, :assessment, :plan)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':registration_id' => $registration_id,
            ':bp' => $bp,
            ':temp' => $temp,
            ':weight' => $weight,
            ':subjective' => $subjective,
            ':objective' => $objective,
            ':assessment' => $assessment,
            ':plan' => $plan
        ]);

        // Insert prescriptions
        if (!empty($medicines)) {
            $presql = "INSERT INTO prescriptions (registration_id, medicine_id, qty, instruction, status)
                       VALUES (:registration_id, :medicine_id, :qty, :instruction, 'Pending')";
            $presStmt = $this->db->prepare($presql);

            foreach ($medicines as $med) {
                if (!empty($med['medicine_id']) && !empty($med['qty'])) {
                    $presStmt->execute([
                        ':registration_id' => $registration_id,
                        ':medicine_id' => $med['medicine_id'],
                        ':qty' => $med['qty'],
                        ':instruction' => $med['instruction'] ?? '3x1 sehari'
                    ]);

                    // Reduce stock
                    $this->db->prepare("UPDATE medicines SET stock = stock - :qty WHERE id = :id")
                        ->execute([':qty' => $med['qty'], ':id' => $med['medicine_id']]);
                }
            }
        }

        // Update registration status
        $this->db->prepare("UPDATE registrations SET status = 'Periksa' WHERE id = :id")
            ->execute([':id' => $registration_id]);

        // Redirect dengan JavaScript untuk menghindari 404
        echo '<script>window.location.href = "/emr";</script>';
        exit;
    }
}
