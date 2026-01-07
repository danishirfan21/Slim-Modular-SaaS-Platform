<?php

namespace App\Controllers;

use App\Models\Company;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class CompanyController
{
    public function index(Request $request, Response $response): Response
    {
        $user = $request->getAttribute('user');

        // Admin can see all companies, others see only their own
        if ($user['role'] === 'super_admin') {
            $companies = Company::with('users')->get();
        } else {
            $companies = Company::where('id', $user['company_id'])->with('users')->get();
        }

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $companies,
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $companyId = $args['id'];

        // Check permission
        if ($user['role'] !== 'super_admin' && $user['company_id'] != $companyId) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Unauthorized',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        $company = Company::with('users', 'modules.module')->find($companyId);

        if (!$company) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Company not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $company,
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function store(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $user = $request->getAttribute('user');

        // Only super admin can create companies
        if ($user['role'] !== 'super_admin') {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Unauthorized',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        $company = Company::create([
            'name' => $data['name'],
            'slug' => $data['slug'] ?? strtolower(str_replace(' ', '-', $data['name'])),
            'domain' => $data['domain'] ?? null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $company,
        ]));

        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $data = $request->getParsedBody();
        $user = $request->getAttribute('user');
        $companyId = $args['id'];

        // Check permission
        if ($user['role'] !== 'super_admin' && $user['company_id'] != $companyId) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Unauthorized',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        $company = Company::find($companyId);

        if (!$company) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Company not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $company->update([
            'name' => $data['name'] ?? $company->name,
            'slug' => $data['slug'] ?? $company->slug,
            'domain' => $data['domain'] ?? $company->domain,
            'is_active' => $data['is_active'] ?? $company->is_active,
        ]);

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $company,
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function destroy(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $companyId = $args['id'];

        // Only super admin can delete companies
        if ($user['role'] !== 'super_admin') {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Unauthorized',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        $company = Company::find($companyId);

        if (!$company) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Company not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $company->delete();

        $response->getBody()->write(json_encode([
            'success' => true,
            'message' => 'Company deleted successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
