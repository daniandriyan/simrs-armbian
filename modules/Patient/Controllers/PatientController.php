<?php
declare(strict_types=1);
namespace Modules\Patient\Controllers;
use App\Core\BaseController;

class PatientController extends BaseController {
    public function index(): string {
        $search = trim($_GET['q'] ?? '');
        $birth_date = $_GET['birth_date'] ?? '';
        $gender = $_GET['gender'] ?? '';
        
        // Build query with search filters
        $sql = "SELECT * FROM patients";
        $conditions = [];
        
        if (!empty($search)) {
            $conditions[] = "(fullname LIKE '%{$search}%' OR nik LIKE '%{$search}%')";
        }
        
        if (!empty($birth_date)) {
            $conditions[] = "birth_date = '{$birth_date}'";
        }
        
        if (!empty($gender)) {
            $conditions[] = "gender = '{$gender}'";
        }
        
        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        $sql .= " ORDER BY id DESC LIMIT 50";
        
        $stmt = $this->db->query($sql);
        $patients = $stmt->fetchAll();
        
        // Get visit count for each patient
        foreach ($patients as &$p) {
            $visitStmt = $this->db->prepare("SELECT COUNT(*) as count FROM registrations WHERE patient_id = ?");
            $visitStmt->execute([$p['id']]);
            $visit = $visitStmt->fetch();
            $p['visit_count'] = $visit['count'];
        }
        
        return $this->render('Patient', 'index', [
            'patients' => $patients, 
            'title' => 'Data Pasien',
            'search' => $search,
            'birth_date' => $birth_date,
            'gender' => $gender
        ]);
    }
    
    public function create(): string {
        return $this->render('Patient', 'create', ['title' => 'Tambah Pasien']);
    }
    
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /patient');
            exit;
        }
        
        $fullname = $_POST['fullname'] ?? '';
        $nik = $_POST['nik'] ?? '';
        $gender = $_POST['gender'] ?? '';
        $birth_date = $_POST['birth_date'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        
        // Check if NIK already exists
        $stmt = $this->db->prepare("SELECT id FROM patients WHERE nik = ?");
        $stmt->execute([$nik]);
        if ($stmt->fetch()) {
            $_SESSION['error'] = 'NIK sudah terdaftar!';
            header('Location: /patient?duplicate=1');
            exit;
        }
        
        // Generate no_rm (max 8 characters)
        $stmt = $this->db->query("SELECT MAX(no_rm) as max_rm FROM patients");
        $row = $stmt->fetch();
        if ($row['max_rm']) {
            $next_rm = intval(substr($row['max_rm'], 1)) + 1;
        } else {
            $next_rm = 1;
        }
        $no_rm = 'R' . str_pad((string)$next_rm, 7, '0', STR_PAD_LEFT);
        
        // Insert patient
        $sql = "INSERT INTO patients (no_rm, fullname, nik, gender, birth_date, phone, address) 
                VALUES (:no_rm, :fullname, :nik, :gender, :birth_date, :phone, :address)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':no_rm' => $no_rm,
            ':fullname' => $fullname,
            ':nik' => $nik,
            ':gender' => $gender,
            ':birth_date' => $birth_date,
            ':phone' => $phone,
            ':address' => $address
        ]);
        
        header('Location: /patient?success=1');
        exit;
    }
}
