<?php

namespace App\Controllers;

use App\Models\Module;
use App\Models\CompanyModule;
use App\Services\ModuleService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ModuleController
{
    private ModuleService $moduleService;

    public function __construct(ModuleService $moduleService)
    {
        $this->moduleService = $moduleService;
    }

    public function index(Request $request, Response $response): Response
    {
        $user = $request->getAttribute('user');

        // Get all available modules
        $availableModules = $this->moduleService->getAvailableModules();

        // Get installed modules for this company
        $installedModules = CompanyModule::where('company_id', $user['company_id'])
            ->with('module')
            ->get();

        $modules = [];
        foreach ($availableModules as $moduleName) {
            $module = Module::where('slug', strtolower($moduleName))->first();
            $isInstalled = $installedModules->contains(function ($item) use ($moduleName) {
                return strtolower($item->module->slug) === strtolower($moduleName);
            });

            $modules[] = [
                'name' => $moduleName,
                'slug' => strtolower($moduleName),
                'is_installed' => $isInstalled,
                'is_active' => $isInstalled,
                'version' => $module->version ?? '1.0.0',
                'description' => $module->description ?? '',
            ];
        }

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $modules,
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function install(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $moduleName = $args['module'];

        // Only admins can install modules
        if (!in_array($user['role'], ['admin', 'super_admin'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Unauthorized',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        $result = $this->moduleService->installModule($moduleName, $user['company_id']);

        if (!$result) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Module not found or installation failed',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $response->getBody()->write(json_encode([
            'success' => true,
            'message' => 'Module installed successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function uninstall(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $moduleName = $args['module'];

        // Only admins can uninstall modules
        if (!in_array($user['role'], ['admin', 'super_admin'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Unauthorized',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        $result = $this->moduleService->uninstallModule($moduleName, $user['company_id']);

        if (!$result) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Module not found or uninstallation failed',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $response->getBody()->write(json_encode([
            'success' => true,
            'message' => 'Module uninstalled successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
