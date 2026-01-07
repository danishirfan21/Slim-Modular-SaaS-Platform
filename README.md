# Slim Modular SaaS Platform

A complete enterprise-grade modular SaaS platform built with Slim Framework 4, Twig, and React. This project demonstrates a professional architecture for building extensible multi-tenant applications with a plugin/module system.

## Architecture Overview

This platform consists of three main components:

1. **Backend API** (Slim 4 + PHP 8.2+ + Eloquent ORM)
2. **Admin Panel** (Server-side rendered with Twig)
3. **Client Frontend** (React + TypeScript + Vite SPA)

## Key Features

- JWT-based authentication
- Multi-tenant architecture with company isolation
- Modular/plugin system for extensibility
- RESTful API design
- Server-side rendering with Twig
- Modern React SPA
- Complete CRUD operations
- Database migrations and seeders

## Tech Stack

### Backend
- **Slim Framework 4** - Lightweight PHP micro-framework
- **PHP-DI** - Dependency injection container
- **Eloquent ORM** - Database abstraction layer
- **Firebase JWT** - Token-based authentication
- **Twig** - Template engine for server-side rendering
- **Respect/Validation** - Input validation

### Frontend
- **React 18** - UI library
- **TypeScript** - Type safety
- **Vite** - Build tool and dev server
- **React Router** - Client-side routing
- **Axios** - HTTP client

## Project Structure

```
Slim Modular SaaS Platform/
├── backend/
│   ├── public/
│   │   └── index.php              # Application entry point
│   ├── src/
│   │   ├── Controllers/           # Request handlers
│   │   │   ├── AuthController.php
│   │   │   ├── CompanyController.php
│   │   │   ├── ModuleController.php
│   │   │   └── AdminController.php
│   │   ├── Middleware/            # Request/response middleware
│   │   │   ├── JwtMiddleware.php
│   │   │   └── TenantMiddleware.php
│   │   ├── Models/                # Eloquent models
│   │   │   ├── User.php
│   │   │   ├── Company.php
│   │   │   ├── Module.php
│   │   │   └── CompanyModule.php
│   │   ├── Routes/                # Route definitions
│   │   │   ├── api.php
│   │   │   └── web.php
│   │   └── Services/              # Business logic
│   │       ├── JwtService.php
│   │       └── ModuleService.php
│   ├── modules/                   # Pluggable modules
│   │   └── Article/
│   │       ├── Controllers/
│   │       ├── Models/
│   │       ├── Routes/
│   │       └── Database/
│   ├── views/                     # Twig templates
│   │   ├── layout.twig
│   │   ├── login.twig
│   │   ├── dashboard.twig
│   │   ├── modules.twig
│   │   ├── articles.twig
│   │   └── article-form.twig
│   ├── config/                    # Configuration files
│   ├── cli/                       # CLI scripts
│   └── composer.json
├── frontend/
│   ├── src/
│   │   ├── api/                   # API client
│   │   ├── components/            # React components
│   │   ├── pages/                 # Page components
│   │   ├── types/                 # TypeScript types
│   │   ├── App.tsx
│   │   └── main.tsx
│   ├── package.json
│   └── vite.config.ts
└── README.md
```

## Installation & Setup

### Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL 5.7+ or MariaDB 10.3+
- Node.js 18+ and npm
- Git

### Backend Setup

1. **Navigate to backend directory:**
   ```bash
   cd backend
   ```

2. **Install PHP dependencies:**
   ```bash
   composer install
   ```

3. **Configure environment:**
   ```bash
   cp .env.example .env
   ```

4. **Edit `.env` file with your database credentials:**
   ```env
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=slim_saas
   DB_USERNAME=root
   DB_PASSWORD=your_password
   JWT_SECRET=your-secret-key-here
   ```

5. **Create database:**
   ```bash
   mysql -u root -p -e "CREATE DATABASE slim_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

6. **Run migrations:**
   ```bash
   php cli/migrate.php
   ```

7. **Seed database with demo data:**
   ```bash
   php cli/seed.php
   ```

8. **Start development server:**
   ```bash
   php -S localhost:8000 -t public
   ```

   Backend API will be available at: `http://localhost:8000`

### Frontend Setup

1. **Navigate to frontend directory:**
   ```bash
   cd frontend
   ```

2. **Install dependencies:**
   ```bash
   npm install
   ```

3. **Configure environment:**
   ```bash
   cp .env.example .env
   ```

4. **Edit `.env` file:**
   ```env
   VITE_API_URL=http://localhost:8000
   ```

5. **Start development server:**
   ```bash
   npm run dev
   ```

   Frontend will be available at: `http://localhost:5173`

## Default Credentials

After running the seeder, you can login with:

- **Email:** admin@acme.com
- **Password:** password123

## API Endpoints

### Authentication
- `POST /api/auth/register` - Register new user and company
- `POST /api/auth/login` - Login user
- `GET /api/auth/me` - Get current user (protected)
- `POST /api/auth/logout` - Logout (protected)

### Companies (Protected)
- `GET /api/companies` - List companies
- `GET /api/companies/{id}` - Get company details
- `POST /api/companies` - Create company (admin only)
- `PUT /api/companies/{id}` - Update company
- `DELETE /api/companies/{id}` - Delete company (admin only)

### Modules (Protected)
- `GET /api/modules` - List available modules
- `POST /api/modules/install/{module}` - Install module
- `POST /api/modules/uninstall/{module}` - Uninstall module

### Articles (Protected - Article Module)
- `GET /api/articles` - List articles
- `GET /api/articles/{id}` - Get article
- `POST /api/articles` - Create article
- `PUT /api/articles/{id}` - Update article
- `DELETE /api/articles/{id}` - Delete article

## Admin Panel URLs

The Twig-based admin panel is available at:

- `http://localhost:8000/admin/login` - Login page
- `http://localhost:8000/admin/dashboard` - Dashboard
- `http://localhost:8000/admin/modules` - Module management
- `http://localhost:8000/admin/articles` - Article listing
- `http://localhost:8000/admin/articles/create` - Create article
- `http://localhost:8000/admin/articles/edit/{id}` - Edit article

## Creating a New Module

Modules are self-contained packages that extend the platform's functionality. Here's how to create one:

### Step 1: Create Module Structure

```
backend/modules/YourModule/
├── Controllers/
│   └── YourController.php
├── Models/
│   └── YourModel.php
├── Routes/
│   └── api.php
└── Database/
    └── migrations.php
```

### Step 2: Define Routes

**modules/YourModule/Routes/api.php:**
```php
<?php

use Modules\YourModule\Controllers\YourController;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app) {
    $container = $app->getContainer();

    $app->group('/api/yourmodule', function (RouteCollectorProxy $group) {
        $group->get('', [YourController::class, 'index']);
        $group->post('', [YourController::class, 'store']);
    })
        ->add(new \App\Middleware\TenantMiddleware())
        ->add(new \App\Middleware\JwtMiddleware($container->get(\App\Services\JwtService::class)));
};
```

### Step 3: Create Model

**modules/YourModule/Models/YourModel.php:**
```php
<?php

namespace Modules\YourModule\Models;

use Illuminate\Database\Eloquent\Model;

class YourModel extends Model
{
    protected $table = 'your_table';
    protected $fillable = ['company_id', 'name'];
}
```

### Step 4: Create Controller

**modules/YourModule/Controllers/YourController.php:**
```php
<?php

namespace Modules\YourModule\Controllers;

use Modules\YourModule\Models\YourModel;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class YourController
{
    public function index(Request $request, Response $response): Response
    {
        $user = $request->getAttribute('user');
        $items = YourModel::where('company_id', $user['company_id'])->get();

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $items
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
```

### Step 5: Create Migrations

**modules/YourModule/Database/migrations.php:**
```php
<?php

use Illuminate\Database\Capsule\Manager as Capsule;

Capsule::schema()->create('your_table', function ($table) {
    $table->id();
    $table->unsignedBigInteger('company_id');
    $table->string('name');
    $table->timestamps();

    $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
});
```

### Step 6: Register Module

The module will be automatically discovered by the ModuleService. Users can install it via:
- Admin Panel: Navigate to Modules page and click Install
- API: `POST /api/modules/install/YourModule`

## Multi-Tenancy

The platform implements row-level multi-tenancy:

1. Every company has isolated data via `company_id` foreign key
2. `TenantMiddleware` validates company access on protected routes
3. All queries automatically scope to the authenticated user's company
4. Module data is also tenant-isolated

## Security Features

- Password hashing using bcrypt
- JWT token-based authentication
- CORS protection
- SQL injection prevention via Eloquent ORM
- XSS protection in Twig templates
- CSRF protection recommended for production

## Production Deployment

### Backend

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Enable Twig caching:
   ```php
   'cache' => __DIR__ . '/../cache/twig'
   ```
3. Use a production web server (Apache/Nginx)
4. Enable HTTPS
5. Set strong JWT secret
6. Configure proper CORS origins

### Frontend

1. Build for production:
   ```bash
   npm run build
   ```
2. Serve `dist/` folder via CDN or static hosting
3. Update `VITE_API_URL` to production API URL

## Testing

### Test Authentication
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@acme.com","password":"password123"}'
```

### Test Protected Endpoint
```bash
curl -X GET http://localhost:8000/api/articles \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Troubleshooting

### Database Connection Failed
- Verify MySQL is running
- Check credentials in `.env`
- Ensure database exists

### CORS Errors
- Verify `CORS_ALLOWED_ORIGINS` in backend `.env`
- Check frontend API URL configuration

### Module Not Loading
- Ensure module directory name matches slug
- Verify routes file exists: `modules/ModuleName/Routes/api.php`
- Check that module is installed via `/api/modules/install/{module}`

## Contributing

This is a demonstration project showing best practices for building modular SaaS platforms. Feel free to use as reference or starting point for your projects.

## License

MIT License - Free to use for personal and commercial projects.

## Contact

For questions about this implementation, please create an issue in the repository.

---

**Built with:** PHP 8.2, Slim 4, React 18, TypeScript, and modern web development practices.
