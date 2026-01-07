<?php

namespace Modules\Article\Controllers;

use Modules\Article\Models\Article;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class ArticleController
{
    public function index(Request $request, Response $response): Response
    {
        $user = $request->getAttribute('user');

        // Get articles for the current company
        $articles = Article::where('company_id', $user['company_id'])
            ->with('author')
            ->orderBy('created_at', 'desc')
            ->get();

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $articles,
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $articleId = $args['id'];

        $article = Article::where('id', $articleId)
            ->where('company_id', $user['company_id'])
            ->with('author')
            ->first();

        if (!$article) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Article not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $article,
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function store(Request $request, Response $response): Response
    {
        $user = $request->getAttribute('user');
        $data = $request->getParsedBody();

        // Validate required fields
        if (empty($data['title']) || empty($data['content'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Title and content are required',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        $article = Article::create([
            'company_id' => $user['company_id'],
            'user_id' => $user['user_id'],
            'title' => $data['title'],
            'slug' => $data['slug'] ?? strtolower(str_replace(' ', '-', $data['title'])),
            'content' => $data['content'],
            'excerpt' => $data['excerpt'] ?? substr(strip_tags($data['content']), 0, 200),
            'featured_image' => $data['featured_image'] ?? null,
            'status' => $data['status'] ?? 'draft',
            'published_at' => $data['published_at'] ?? null,
        ]);

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $article,
            'message' => 'Article created successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $articleId = $args['id'];
        $data = $request->getParsedBody();

        $article = Article::where('id', $articleId)
            ->where('company_id', $user['company_id'])
            ->first();

        if (!$article) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Article not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $article->update([
            'title' => $data['title'] ?? $article->title,
            'slug' => $data['slug'] ?? $article->slug,
            'content' => $data['content'] ?? $article->content,
            'excerpt' => $data['excerpt'] ?? $article->excerpt,
            'featured_image' => $data['featured_image'] ?? $article->featured_image,
            'status' => $data['status'] ?? $article->status,
            'published_at' => $data['published_at'] ?? $article->published_at,
        ]);

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $article,
            'message' => 'Article updated successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function destroy(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $articleId = $args['id'];

        $article = Article::where('id', $articleId)
            ->where('company_id', $user['company_id'])
            ->first();

        if (!$article) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Article not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $article->delete();

        $response->getBody()->write(json_encode([
            'success' => true,
            'message' => 'Article deleted successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
