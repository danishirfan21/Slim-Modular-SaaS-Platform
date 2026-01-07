# Module Development Guide

Learn how to create custom modules/plugins for the Slim Modular SaaS Platform.

## What is a Module?

A module is a self-contained package that extends the platform's functionality. Modules can:

- Add new API endpoints
- Create new database tables
- Provide business logic
- Integrate with external services
- Be installed/uninstalled dynamically

## Module Architecture

Each module follows this structure:

```
backend/modules/ModuleName/
├── Controllers/          # Request handlers
│   └── *.php
├── Models/              # Eloquent models
│   └── *.php
├── Routes/              # Route definitions
│   └── api.php         # Required
├── Database/            # Database schema
│   └── migrations.php  # Optional
└── Services/           # Business logic (optional)
    └── *.php
```

## Tutorial: Creating a Task Management Module

Let's create a complete "Tasks" module step by step.

### Step 1: Create Directory Structure

```bash
cd backend/modules
mkdir -p Tasks/Controllers Tasks/Models Tasks/Routes Tasks/Database
```

### Step 2: Create the Model

**File:** `backend/modules/Tasks/Models/Task.php`

```php
<?php

namespace Modules\Tasks\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Company;
use App\Models\User;

class Task extends Model
{
    protected $table = 'tasks';

    protected $fillable = [
        'company_id',
        'user_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
```

### Step 3: Create the Controller

**File:** `backend/modules/Tasks/Controllers/TaskController.php`

```php
<?php

namespace Modules\Tasks\Controllers;

use Modules\Tasks\Models\Task;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class TaskController
{
    public function index(Request $request, Response $response): Response
    {
        $user = $request->getAttribute('user');

        $tasks = Task::where('company_id', $user['company_id'])
            ->with('assignee')
            ->orderBy('created_at', 'desc')
            ->get();

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $tasks,
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $taskId = $args['id'];

        $task = Task::where('id', $taskId)
            ->where('company_id', $user['company_id'])
            ->with('assignee')
            ->first();

        if (!$task) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Task not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $task,
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function store(Request $request, Response $response): Response
    {
        $user = $request->getAttribute('user');
        $data = $request->getParsedBody();

        if (empty($data['title'])) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Title is required',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }

        $task = Task::create([
            'company_id' => $user['company_id'],
            'user_id' => $data['user_id'] ?? $user['user_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'pending',
            'priority' => $data['priority'] ?? 'medium',
            'due_date' => $data['due_date'] ?? null,
        ]);

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $task,
            'message' => 'Task created successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }

    public function update(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $taskId = $args['id'];
        $data = $request->getParsedBody();

        $task = Task::where('id', $taskId)
            ->where('company_id', $user['company_id'])
            ->first();

        if (!$task) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Task not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $task->update([
            'title' => $data['title'] ?? $task->title,
            'description' => $data['description'] ?? $task->description,
            'status' => $data['status'] ?? $task->status,
            'priority' => $data['priority'] ?? $task->priority,
            'due_date' => $data['due_date'] ?? $task->due_date,
        ]);

        $response->getBody()->write(json_encode([
            'success' => true,
            'data' => $task,
            'message' => 'Task updated successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }

    public function destroy(Request $request, Response $response, array $args): Response
    {
        $user = $request->getAttribute('user');
        $taskId = $args['id'];

        $task = Task::where('id', $taskId)
            ->where('company_id', $user['company_id'])
            ->first();

        if (!$task) {
            $response->getBody()->write(json_encode([
                'success' => false,
                'message' => 'Task not found',
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }

        $task->delete();

        $response->getBody()->write(json_encode([
            'success' => true,
            'message' => 'Task deleted successfully',
        ]));

        return $response->withHeader('Content-Type', 'application/json');
    }
}
```

### Step 4: Define Routes

**File:** `backend/modules/Tasks/Routes/api.php`

```php
<?php

use Modules\Tasks\Controllers\TaskController;
use App\Middleware\JwtMiddleware;
use App\Middleware\TenantMiddleware;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app) {
    $container = $app->getContainer();

    // Task routes (protected)
    $app->group('/api/tasks', function (RouteCollectorProxy $group) {
        $group->get('', [TaskController::class, 'index']);
        $group->post('', [TaskController::class, 'store']);
        $group->get('/{id}', [TaskController::class, 'show']);
        $group->put('/{id}', [TaskController::class, 'update']);
        $group->delete('/{id}', [TaskController::class, 'destroy']);
    })
        ->add(new TenantMiddleware())
        ->add(new JwtMiddleware($container->get(\App\Services\JwtService::class)));
};
```

### Step 5: Create Database Migration

**File:** `backend/modules/Tasks/Database/migrations.php`

```php
<?php

use Illuminate\Database\Capsule\Manager as Capsule;

// Create tasks table
Capsule::schema()->create('tasks', function ($table) {
    $table->id();
    $table->unsignedBigInteger('company_id');
    $table->unsignedBigInteger('user_id');
    $table->string('title');
    $table->text('description')->nullable();
    $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
    $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');
    $table->timestamp('due_date')->nullable();
    $table->timestamps();

    $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

    $table->index(['company_id', 'status']);
    $table->index(['user_id', 'status']);
});
```

### Step 6: Install the Module

Now install your module via API or Admin Panel:

**Via API:**
```bash
curl -X POST http://localhost:8000/api/modules/install/Tasks \
  -H "Authorization: Bearer YOUR_TOKEN"
```

**Via Admin Panel:**
1. Go to `http://localhost:8000/admin/modules`
2. Click "Install" next to Tasks module

### Step 7: Test Your Module

```bash
# Create a task
curl -X POST http://localhost:8000/api/tasks \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "My First Task",
    "description": "This is a test task",
    "status": "pending",
    "priority": "high"
  }'

# Get all tasks
curl -X GET http://localhost:8000/api/tasks \
  -H "Authorization: Bearer YOUR_TOKEN"

# Update task
curl -X PUT http://localhost:8000/api/tasks/1 \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"status": "completed"}'

# Delete task
curl -X DELETE http://localhost:8000/api/tasks/1 \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## Advanced Module Features

### Adding Services

**File:** `backend/modules/Tasks/Services/TaskNotificationService.php`

```php
<?php

namespace Modules\Tasks\Services;

use Modules\Tasks\Models\Task;

class TaskNotificationService
{
    public function sendDueReminder(Task $task): bool
    {
        // Send email notification
        // Integration with email service
        return true;
    }

    public function notifyAssignee(Task $task): bool
    {
        // Notify assignee via email/push notification
        return true;
    }
}
```

### Adding Validation

```php
use Respect\Validation\Validator as v;

public function store(Request $request, Response $response): Response
{
    $data = $request->getParsedBody();

    // Validate input
    $titleValidator = v::stringType()->notEmpty()->length(1, 255);
    $priorityValidator = v::in(['low', 'medium', 'high', 'urgent']);

    if (!$titleValidator->validate($data['title'] ?? '')) {
        $response->getBody()->write(json_encode([
            'success' => false,
            'message' => 'Invalid title',
        ]));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
    }

    // Continue with task creation...
}
```

### Adding Relationships

```php
// In Task model
public function comments()
{
    return $this->hasMany(TaskComment::class);
}

public function tags()
{
    return $this->belongsToMany(Tag::class, 'task_tags');
}

// Usage in controller
$task = Task::with(['assignee', 'comments', 'tags'])
    ->where('id', $taskId)
    ->first();
```

## Module Best Practices

### 1. Multi-Tenancy
Always filter by `company_id`:
```php
Task::where('company_id', $user['company_id'])->get();
```

### 2. Authorization
Check user permissions before allowing actions:
```php
if (!in_array($user['role'], ['admin', 'super_admin'])) {
    // Return 403 Forbidden
}
```

### 3. Error Handling
Always validate input and return appropriate status codes:
```php
if (!$resource) {
    return $response->withStatus(404);
}
```

### 4. Response Format
Keep response format consistent:
```php
return json_encode([
    'success' => true/false,
    'data' => $result,
    'message' => 'Optional message'
]);
```

### 5. Database Indexes
Add indexes for commonly queried columns:
```php
$table->index(['company_id', 'status']);
$table->index('created_at');
```

## Module Configuration

Modules can store configuration in the `modules` table:

```php
$module = Module::where('slug', 'tasks')->first();
$module->update([
    'config' => [
        'allow_comments' => true,
        'max_tasks_per_user' => 100,
        'notification_enabled' => true,
    ]
]);

// Access config
$config = $module->config;
if ($config['allow_comments']) {
    // Enable comments
}
```

## Module Lifecycle Hooks

You can add lifecycle methods:

```php
class TasksModule
{
    public function onInstall(): void
    {
        // Run migrations
        // Create default data
        // Send welcome email
    }

    public function onUninstall(): void
    {
        // Cleanup data
        // Remove cache
    }

    public function onUpgrade(string $fromVersion, string $toVersion): void
    {
        // Run upgrade migrations
    }
}
```

## Testing Your Module

Create a test file:

```php
// tests/TaskModuleTest.php

public function testCreateTask()
{
    $token = $this->getAuthToken();

    $response = $this->request('POST', '/api/tasks', [
        'title' => 'Test Task',
        'status' => 'pending'
    ], $token);

    $this->assertEquals(201, $response->getStatusCode());
    $data = json_decode($response->getBody(), true);
    $this->assertTrue($data['success']);
}
```

## Module Distribution

To share your module:

1. Create a `module.json` manifest:
```json
{
  "name": "Tasks",
  "slug": "tasks",
  "version": "1.0.0",
  "description": "Task management module",
  "author": "Your Name",
  "dependencies": [],
  "requires_php": "8.2"
}
```

2. Package as ZIP:
```bash
cd modules
zip -r tasks-1.0.0.zip Tasks/
```

3. Share via repository or marketplace

## Common Module Ideas

- **CRM Module** - Customer relationship management
- **Invoice Module** - Billing and invoicing
- **Analytics Module** - Custom analytics and reports
- **Chat Module** - Real-time messaging
- **Calendar Module** - Event management
- **Email Module** - Email marketing campaigns
- **Inventory Module** - Stock management
- **HR Module** - Human resources management

## Need Help?

- Review existing modules in `backend/modules/`
- Check the Article module as reference
- Read Slim Framework docs: https://www.slimframework.com/
- Read Eloquent docs: https://laravel.com/docs/eloquent

---

**Happy Module Development!** 🚀
