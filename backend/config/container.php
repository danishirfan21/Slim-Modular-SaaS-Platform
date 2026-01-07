<?php

use DI\ContainerBuilder;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use Psr\Container\ContainerInterface;
use App\Services\JwtService;
use App\Services\ModuleService;

$containerBuilder = new ContainerBuilder();

$containerBuilder->addDefinitions([
    // Twig
    Twig::class => function (ContainerInterface $c) {
        $twig = Twig::create(__DIR__ . '/../views', [
            'cache' => false, // Set to 'path/to/cache' in production
            'debug' => $_ENV['APP_DEBUG'] ?? true,
        ]);

        return $twig;
    },

    // JWT Service
    JwtService::class => function (ContainerInterface $c) {
        return new JwtService(
            $_ENV['JWT_SECRET'] ?? 'secret',
            (int)($_ENV['JWT_EXPIRY'] ?? 3600)
        );
    },

    // Module Service
    ModuleService::class => function (ContainerInterface $c) {
        return new ModuleService();
    },
]);

return $containerBuilder->build();
