<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Services\JwtService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Respect\Validation\Validator as v;

class AuthController
{
    private JwtService $jwtService;

    public function __construct(JwtService $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    public function register(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        // Validation
        $errors = [];

        if (!v::email()->validate($data['email'] ?? '')) {
            $errors[] = 'Invalid email address';
        }

        if (!v::stringType()->length(6)->validate($data['password'] ?? '')) {
            $errors[] = 'Password must be at least 6 characters';
        }

        if (!v::stringType()->notEmpty()->validate($data['name'] ?? '')) {
            $errors[] = 'Name is required';
        }

        if (!v::stringType()->notEmpty()->validate($data['company_name'] ?? '')) {
            $errors[] = 'Company name is required';
        }

        if (!empty($errors)) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'errors' => $errors,
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        // Check if user exists
        $existingUser = User::where('email', $data['email'])->first();
        if ($existingUser) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'User already exists',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        // Create company
        $company = Company::create([
            'name' => $data['company_name'],
            'slug' => strtolower(str_replace(' ', '-', $data['company_name'])),
            'is_active' => true,
        ]);

        // Create user
        $user = User::create([
            'company_id' => $company->id,
            'email' => $data['email'],
            'password' => User::hashPassword($data['password']),
            'name' => $data['name'],
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Generate token
        $token = $this->jwtService->generate([
            'user_id' => $user->id,
            'company_id' => $company->id,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        $response->getBody()->write(json_encode([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
                'role' => $user->role,
                'company_id' => $user->company_id,
            ],
        ]));

        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }

    public function login(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();

        // Validation
        if (empty($data['email']) || empty($data['password'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Email and password are required',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        // Find user
        $user = User::where('email', $data['email'])->first();

        if (!$user || !$user->verifyPassword($data['password'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Invalid credentials',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(401);
        }

        if (!$user->is_active) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Account is inactive',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(403);
        }

        // Generate token
        $token = $this->jwtService->generate([
            'user_id' => $user->id,
            'company_id' => $user->company_id,
            'email' => $user->email,
            'role' => $user->role,
        ]);

        $response->getBody()->write(json_encode([
            'success' => true,
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
                'role' => $user->role,
                'company_id' => $user->company_id,
            ],
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function me(Request $request, Response $response): Response
    {
        $user = $request->getAttribute('user');

        $response->getBody()->write(json_encode([
            'success' => true,
            'user' => $user,
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function logout(Request $request, Response $response): Response
    {
        $response->getBody()->write(json_encode([
            'success' => true,
            'message' => 'Logged out successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
