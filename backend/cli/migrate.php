<?php

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Illuminate\Database\Capsule\Manager as Capsule;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

// Initialize database
require __DIR__ . '/../config/database.php';

echo "Running migrations...\n\n";

// Companies table
if (!Capsule::schema()->hasTable('companies')) {
    Capsule::schema()->create('companies', function ($table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique();
        $table->string('domain')->nullable();
        $table->json('settings')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
    echo "✓ Created companies table\n";
}

// Users table
if (!Capsule::schema()->hasTable('users')) {
    Capsule::schema()->create('users', function ($table) {
        $table->id();
        $table->unsignedBigInteger('company_id');
        $table->string('email')->unique();
        $table->string('password');
        $table->string('name');
        $table->enum('role', ['super_admin', 'admin', 'user'])->default('user');
        $table->boolean('is_active')->default(true);
        $table->timestamps();

        $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
    });
    echo "✓ Created users table\n";
}

// Modules table
if (!Capsule::schema()->hasTable('modules')) {
    Capsule::schema()->create('modules', function ($table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->string('version')->default('1.0.0');
        $table->boolean('is_system')->default(false);
        $table->boolean('is_active')->default(true);
        $table->json('config')->nullable();
        $table->timestamps();
    });
    echo "✓ Created modules table\n";
}

// Company Modules table (pivot)
if (!Capsule::schema()->hasTable('company_modules')) {
    Capsule::schema()->create('company_modules', function ($table) {
        $table->id();
        $table->unsignedBigInteger('company_id');
        $table->unsignedBigInteger('module_id');
        $table->boolean('is_active')->default(true);
        $table->json('settings')->nullable();
        $table->timestamps();

        $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
        $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');

        $table->unique(['company_id', 'module_id']);
    });
    echo "✓ Created company_modules table\n";
}

echo "\n✅ All migrations completed successfully!\n";
