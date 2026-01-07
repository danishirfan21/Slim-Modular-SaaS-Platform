# Backend - Slim Modular SaaS API

This is the backend API built with Slim Framework 4 and Eloquent ORM.

## Quick Start

1. Install dependencies:
   ```bash
   composer install
   ```

2. Copy environment file:
   ```bash
   cp .env.example .env
   ```

3. Configure database in `.env`

4. Run migrations:
   ```bash
   php cli/migrate.php
   ```

5. Seed data:
   ```bash
   php cli/seed.php
   ```

6. Start server:
   ```bash
   php -S localhost:8000 -t public
   ```

## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication

All protected endpoints require a JWT token in the Authorization header:
```
Authorization: Bearer YOUR_TOKEN_HERE
```

### Endpoints

#### POST /auth/register
Register a new user and company.

Request:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "company_name": "Acme Corp"
}
```

Response:
```json
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "user": {
    "id": 1,
    "email": "john@example.com",
    "name": "John Doe",
    "role": "admin",
    "company_id": 1
  }
}
```

#### POST /auth/login
Login existing user.

Request:
```json
{
  "email": "admin@acme.com",
  "password": "password123"
}
```

#### GET /companies
List all companies (protected).

#### GET /modules
List available modules (protected).

#### POST /modules/install/{module}
Install a module for your company (protected).

#### GET /articles
List articles (protected, requires Article module).

#### POST /articles
Create article (protected, requires Article module).

## Module Structure

Modules are located in `modules/` directory. Each module should have:

```
modules/ModuleName/
├── Controllers/
├── Models/
├── Routes/
│   └── api.php
└── Database/
    └── migrations.php
```

## Database Schema

### users
- id
- company_id (FK)
- email
- password
- name
- role (super_admin, admin, user)
- is_active
- timestamps

### companies
- id
- name
- slug
- domain
- settings (JSON)
- is_active
- timestamps

### modules
- id
- name
- slug
- description
- version
- is_system
- is_active
- config (JSON)
- timestamps

### company_modules
- id
- company_id (FK)
- module_id (FK)
- is_active
- settings (JSON)
- timestamps

### articles (Article Module)
- id
- company_id (FK)
- user_id (FK)
- title
- slug
- content
- excerpt
- featured_image
- status (draft, published, archived)
- published_at
- timestamps

## Admin Panel (Twig)

Server-side rendered admin panel available at:

- `/admin/login` - Login page
- `/admin/dashboard` - Dashboard
- `/admin/modules` - Module management
- `/admin/articles` - Article management

## Testing

Test authentication:
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password123"}'
```

Test protected endpoint:
```bash
curl -X GET http://localhost:8000/api/articles \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Composer Scripts

```bash
composer start       # Start development server
composer migrate     # Run migrations
composer seed        # Seed database
```
