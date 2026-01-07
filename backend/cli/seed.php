<?php

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Models\Company;
use App\Models\User;
use App\Models\Module;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Initialize database
require __DIR__ . '/../config/database.php';

echo "Seeding database...\n\n";

// Create demo company
$company = Company::firstOrCreate(
    ['slug' => 'acme-corp'],
    [
        'name' => 'Acme Corporation',
        'domain' => 'acme.example.com',
        'is_active' => true,
    ]
);
echo "✓ Created company: {$company->name}\n";

// Create admin user
$adminUser = User::firstOrCreate(
    ['email' => 'admin@acme.com'],
    [
        'company_id' => $company->id,
        'password' => User::hashPassword('password123'),
        'name' => 'Admin User',
        'role' => 'admin',
        'is_active' => true,
    ]
);
echo "✓ Created admin user: {$adminUser->email} (password: password123)\n";

// Create regular user
$regularUser = User::firstOrCreate(
    ['email' => 'user@acme.com'],
    [
        'company_id' => $company->id,
        'password' => User::hashPassword('password123'),
        'name' => 'Regular User',
        'role' => 'user',
        'is_active' => true,
    ]
);
echo "✓ Created regular user: {$regularUser->email} (password: password123)\n";

// Create Article module entry
$articleModule = Module::firstOrCreate(
    ['slug' => 'article'],
    [
        'name' => 'Article',
        'description' => 'Article management module',
        'version' => '1.0.0',
        'is_system' => false,
        'is_active' => true,
    ]
);
echo "✓ Created Article module\n";

echo "\n✅ Seeding completed successfully!\n";
echo "\nLogin credentials:\n";
echo "Email: admin@acme.com\n";
echo "Password: password123\n";
