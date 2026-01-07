<?php

use App\Controllers\AuthController;
use App\Controllers\CompanyController;
use App\Controllers\ModuleController;
use App\Middleware\JwtMiddleware;
use App\Middleware\TenantMiddleware;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app) {
    $container = $app->getContainer();

    // Public routes
    $app->group('/api/auth', function (RouteCollectorProxy $group) use ($container) {
        $group->post('/register', [AuthController::class, 'register']);
        $group->post('/login', [AuthController::class, 'login']);
    });

    // Protected routes
    $app->group('/api', function (RouteCollectorProxy $group) use ($container) {
        // Auth routes
        $group->group('/auth', function (RouteCollectorProxy $group) {
            $group->get('/me', [AuthController::class, 'me']);
            $group->post('/logout', [AuthController::class, 'logout']);
        });

        // Company routes
        $group->group('/companies', function (RouteCollectorProxy $group) {
            $group->get('', [CompanyController::class, 'index']);
            $group->post('', [CompanyController::class, 'store']);
            $group->get('/{id}', [CompanyController::class, 'show']);
            $group->put('/{id}', [CompanyController::class, 'update']);
            $group->delete('/{id}', [CompanyController::class, 'destroy']);
        });

        // Module routes
        $group->group('/modules', function (RouteCollectorProxy $group) {
            $group->get('', [ModuleController::class, 'index']);
            $group->post('/install/{module}', [ModuleController::class, 'install']);
            $group->post('/uninstall/{module}', [ModuleController::class, 'uninstall']);
        });
    })
        ->add(new TenantMiddleware())
        ->add(new JwtMiddleware($container->get(\App\Services\JwtService::class)));
};
