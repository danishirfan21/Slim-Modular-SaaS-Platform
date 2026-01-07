<?php

use Slim\Factory\AppFactory;
use Slim\Views\TwigMiddleware;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Initialize database
require __DIR__ . '/../config/database.php';

// Create container
$container = require __DIR__ . '/../config/container.php';

// Create Slim app
AppFactory::setContainer($container);
$app = AppFactory::create();

// Add error middleware
$app->addErrorMiddleware(
    $_ENV['APP_DEBUG'] ?? true,
    true,
    true
);

// Add body parsing middleware
$app->addBodyParsingMiddleware();

// CORS Middleware
$app->add(function ($request, $handler) {
    $response = $handler->handle($request);
    $origin = $request->getHeaderLine('Origin');

    $allowedOrigins = explode(',', $_ENV['CORS_ALLOWED_ORIGINS'] ?? 'http://localhost:5173');

    if (in_array($origin, $allowedOrigins)) {
        return $response
            ->withHeader('Access-Control-Allow-Origin', $origin)
            ->withHeader('Access-Control-Allow-Headers', 'X-Requested-With, Content-Type, Accept, Origin, Authorization')
            ->withHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, PATCH, OPTIONS')
            ->withHeader('Access-Control-Allow-Credentials', 'true');
    }

    return $response;
});

// Handle preflight requests
$app->options('/{routes:.+}', function ($request, $response) {
    return $response;
});

// Add Twig middleware
$app->add(TwigMiddleware::createFromContainer($app, Twig::class));

// Register routes
$apiRoutes = require __DIR__ . '/../src/Routes/api.php';
$apiRoutes($app);

$webRoutes = require __DIR__ . '/../src/Routes/web.php';
$webRoutes($app);

// Load module routes
$moduleService = $container->get(\App\Services\ModuleService::class);
$activeModules = $moduleService->getActiveModules();

foreach ($activeModules as $moduleName) {
    $routeFile = __DIR__ . "/../modules/{$moduleName}/Routes/api.php";
    if (file_exists($routeFile)) {
        $moduleRoutes = require $routeFile;
        $moduleRoutes($app);
    }
}

$app->run();
