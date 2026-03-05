<?php
declare(strict_types=1);

namespace Modules\Settings\Controllers;

use App\Core\BaseController;

class MasterDataController extends BaseController
{
    public function doctors(): string
    {
        $sql = "SELECT d.*, c.name as clinic_name 
                FROM doctors d 
                LEFT JOIN clinics c ON d.clinic_id = c.id 
                ORDER BY d.fullname ASC";
        return $this->render('Settings', 'doctors', [
            'title' => 'Manajemen Dokter',
            'doctors' => $this->db->query($sql)->fetchAll()
        ]);
    }

    public function storeDoctor(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /settings/doctors');
            exit;
        }

        $fullname = $_POST['fullname'] ?? '';
        $specialization = $_POST['specialization'] ?? '';
        $clinic_id = $_POST['clinic_id'] ?? null;

        $sql = "INSERT INTO doctors (fullname, specialization, clinic_id) 
                VALUES (:fullname, :specialization, :clinic_id)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':fullname' => $fullname,
            ':specialization' => $specialization,
            ':clinic_id' => $clinic_id ?: null
        ]);

        header('Location: /settings/doctors?success=1');
        exit;
    }

    public function clinics(): string
    {
        $clinics = $this->db->query("SELECT * FROM clinics ORDER BY name ASC")->fetchAll();
        return $this->render('Settings', 'clinics', [
            'title' => 'Manajemen Poliklinik',
            'clinics' => $clinics
        ]);
    }

    public function storeClinic(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /settings/clinics');
            exit;
        }

        $name = $_POST['name'] ?? '';
        $code = $_POST['code'] ?? '';

        $sql = "INSERT INTO clinics (name, code) VALUES (:name, :code)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':code' => strtoupper($code)
        ]);

        header('Location: /settings/clinics?success=1');
        exit;
    }
}
