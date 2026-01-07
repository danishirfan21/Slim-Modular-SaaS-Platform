<?php

namespace App\Services;

use App\Models\Module;
use App\Models\CompanyModule;

class ModuleService
{
    private string $modulesPath;

    public function __construct()
    {
        $this->modulesPath = __DIR__ . '/../../modules';
    }

    public function getAvailableModules(): array
    {
        if (!is_dir($this->modulesPath)) {
            return [];
        }

        $modules = [];
        $directories = scandir($this->modulesPath);

        foreach ($directories as $dir) {
            if ($dir === '.' || $dir === '..') {
                continue;
            }

            $modulePath = $this->modulesPath . '/' . $dir;
            if (is_dir($modulePath)) {
                $modules[] = $dir;
            }
        }

        return $modules;
    }

    public function getActiveModules(): array
    {
        $modules = Module::where('is_active', true)->get();
        return $modules->pluck('slug')->toArray();
    }

    public function installModule(string $moduleName, int $companyId): bool
    {
        // Check if module exists in filesystem
        $modulePath = $this->modulesPath . '/' . $moduleName;
        if (!is_dir($modulePath)) {
            return false;
        }

        // Create or get module record
        $module = Module::firstOrCreate(
            ['slug' => strtolower($moduleName)],
            [
                'name' => $moduleName,
                'description' => "Module: {$moduleName}",
                'version' => '1.0.0',
                'is_active' => true,
            ]
        );

        // Run migrations if exists
        $this->runModuleMigrations($moduleName);

        // Activate for company
        CompanyModule::firstOrCreate(
            [
                'company_id' => $companyId,
                'module_id' => $module->id,
            ],
            [
                'is_active' => true,
            ]
        );

        return true;
    }

    public function uninstallModule(string $moduleName, int $companyId): bool
    {
        $module = Module::where('slug', strtolower($moduleName))->first();

        if (!$module) {
            return false;
        }

        // Deactivate for company
        CompanyModule::where('company_id', $companyId)
            ->where('module_id', $module->id)
            ->delete();

        return true;
    }

    private function runModuleMigrations(string $moduleName): void
    {
        $migrationsPath = $this->modulesPath . '/' . $moduleName . '/Database/migrations.php';

        if (file_exists($migrationsPath)) {
            require_once $migrationsPath;
        }
    }

    public function isModuleActiveForCompany(int $companyId, string $moduleName): bool
    {
        $module = Module::where('slug', strtolower($moduleName))->first();

        if (!$module) {
            return false;
        }

        return CompanyModule::where('company_id', $companyId)
            ->where('module_id', $module->id)
            ->where('is_active', true)
            ->exists();
    }
}
