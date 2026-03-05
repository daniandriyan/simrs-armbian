<?php
declare(strict_types=1);

namespace Modules\Settings;

use App\Core\BaseModule;
use App\Core\Router;
use Modules\Settings\Controllers\MasterDataController;

class Module extends BaseModule
{
    public function getName(): string { return 'Pengaturan'; }
    public function getIcon(): string { return 'bi-gear-fill'; }

    public function getMenu(): array
    {
        return [
            ['label' => 'Data Dokter', 'url' => '/settings/doctors'],
            ['label' => 'Data Poliklinik', 'url' => '/settings/clinics']
        ];
    }

    public function getRoutes(Router $router): void
    {
        // Doctors
        $router->get('/settings/doctors', [MasterDataController::class, 'doctors']);
        $router->post('/settings/doctors/store', [MasterDataController::class, 'storeDoctor']);
        
        // Clinics
        $router->get('/settings/clinics', [MasterDataController::class, 'clinics']);
        $router->post('/settings/clinics/store', [MasterDataController::class, 'storeClinic']);
    }
}
