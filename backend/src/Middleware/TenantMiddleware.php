<?php

namespace App\Middleware;

use App\Models\Company;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

class TenantMiddleware
{
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        $user = $request->getAttribute('user');

        if (!$user || empty($user['company_id'])) {
            $response = new SlimResponse();
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Company information missing',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        // Verify company is active
        $company = Company::find($user['company_id']);

        if (!$company || !$company->is_active) {
            $response = new SlimResponse();
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Company is inactive or not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        // Add company to request
        $request = $request->withAttribute('company', $company);

        return $handler->handle($request);
    }
}
