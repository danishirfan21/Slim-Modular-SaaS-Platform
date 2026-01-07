<?php

namespace App\Middleware;

use App\Services\JwtService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

class JwtMiddleware
{
    private JwtService $jwtService;

    public function __construct(JwtService $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        $authHeader = $request->getHeaderLine('Authorization');

        if (empty($authHeader)) {
            $response = new SlimResponse();
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Authorization header missing',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }

        // Extract token from "Bearer <token>"
        $token = str_replace('Bearer ', '', $authHeader);

        $decoded = $this->jwtService->decode($token);

        if (!$decoded) {
            $response = new SlimResponse();
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Invalid or expired token',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }

        // Add user data to request
        $request = $request->withAttribute('user', $decoded);

        return $handler->handle($request);
    }
}
