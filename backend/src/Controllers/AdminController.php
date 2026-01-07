<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

class AdminController
{
    private Twig $twig;

    public function __construct(Twig $twig)
    {
        $this->twig = $twig;
    }

    public function loginPage(Request $request, Response $response): Response
    {
        return $this->twig->render($response, 'login.twig', [
            'title' => 'Login',
            'api_url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
        ]);
    }

    public function dashboard(Request $request, Response $response): Response
    {
        return $this->twig->render($response, 'dashboard.twig', [
            'title' => 'Dashboard',
            'api_url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
        ]);
    }

    public function modules(Request $request, Response $response): Response
    {
        return $this->twig->render($response, 'modules.twig', [
            'title' => 'Modules',
            'api_url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
        ]);
    }

    public function articles(Request $request, Response $response): Response
    {
        return $this->twig->render($response, 'articles.twig', [
            'title' => 'Articles',
            'api_url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
        ]);
    }

    public function createArticle(Request $request, Response $response): Response
    {
        return $this->twig->render($response, 'article-form.twig', [
            'title' => 'Create Article',
            'api_url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
            'mode' => 'create',
        ]);
    }

    public function editArticle(Request $request, Response $response, array $args): Response
    {
        return $this->twig->render($response, 'article-form.twig', [
            'title' => 'Edit Article',
            'api_url' => $_ENV['APP_URL'] ?? 'http://localhost:8000',
            'mode' => 'edit',
            'article_id' => $args['id'],
        ]);
    }
}
