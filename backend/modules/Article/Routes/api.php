<?php

use Modules\Article\Controllers\ArticleController;
use App\Middleware\JwtMiddleware;
use App\Middleware\TenantMiddleware;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app) {
    $container = $app->getContainer();

    // Article routes (protected)
    $app->group('/api/articles', function (RouteCollectorProxy $group) {
        $group->get('', [ArticleController::class, 'index']);
        $group->post('', [ArticleController::class, 'store']);
        $group->get('/{id}', [ArticleController::class, 'show']);
        $group->put('/{id}', [ArticleController::class, 'update']);
        $group->delete('/{id}', [ArticleController::class, 'destroy']);
    })
        ->add(new TenantMiddleware())
        ->add(new JwtMiddleware($container->get(\App\Services\JwtService::class)));
};
