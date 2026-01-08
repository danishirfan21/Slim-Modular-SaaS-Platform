<?php

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable('/app/backend');
$dotenv->load();

// Initialize database
require __DIR__ . '/../config/database.php';

// Create container
$container = require __DIR__ . '/../config/container.php';

$moduleService = $container->get(\App\Services\ModuleService::class);
$moduleService->install('Article');

echo "Article module installed successfully!\n";
