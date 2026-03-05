<?php
declare(strict_types=1);

namespace App\Core;

class ModuleManager
{
    private array $modules = [];
    private Application $app;

    public function __construct(Application $app)
    {
        $this->app = $app;
    }

    public function discover(): void
    {
        $modulePath = Application::$ROOT_DIR . '/modules';
        error_log("Module path: " . $modulePath . " | exists: " . (is_dir($modulePath) ? 'YES' : 'NO'));
        
        if (!is_dir($modulePath)) return;

        $folders = array_filter(glob($modulePath . '/*'), 'is_dir');
        error_log("Folders found: " . print_r($folders, true));

        foreach ($folders as $folder) {
            $moduleName = basename($folder);
            $className = "Modules\\{$moduleName}\\Module";
            error_log("Checking class: {$className} | exists: " . (class_exists($className) ? 'YES' : 'NO'));

            if (class_exists($className)) {
                $moduleInstance = new $className($this->app);
                $this->modules[$moduleName] = $moduleInstance;
                $moduleInstance->getRoutes($this->app->router);
                error_log("Loaded module: {$moduleName}");
            }
        }
    }

    public function getSidebarMenu(): array
    {
        $menu = [];
        foreach ($this->modules as $module) {
            $menu[] = [
                'name' => $module->getName(),
                'icon' => $module->getIcon(),
                'items' => $module->getMenu()
            ];
        }
        return $menu;
    }
}
