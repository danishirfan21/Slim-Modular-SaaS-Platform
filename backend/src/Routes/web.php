<?php

use App\Controllers\AdminController;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app) {
    $container = $app->getContainer();

    // Admin routes (Twig views)
    $app->group('/admin', function (RouteCollectorProxy $group) use ($container) {
        $group->get('/login', [AdminController::class, 'loginPage']);
        $group->get('/dashboard', [AdminController::class, 'dashboard']);
        $group->get('/modules', [AdminController::class, 'modules']);
        $group->get('/articles', [AdminController::class, 'articles']);
        $group->get('/articles/create', [AdminController::class, 'createArticle']);
        $group->get('/articles/edit/{id}', [AdminController::class, 'editArticle']);
    });

    // Root redirect
    $app->get('/', function ($request, $response) {
        return $response
            ->withHeader('Location', '/admin/login')
            ->withStatus(302);
    });
};
