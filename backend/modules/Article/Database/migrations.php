<?php

use Illuminate\Database\Capsule\Manager as Capsule;

// Create articles table
Capsule::schema()->create('articles', function ($table) {
    $table->id();
    $table->unsignedBigInteger('company_id');
    $table->unsignedBigInteger('user_id');
    $table->string('title');
    $table->string('slug')->unique();
    $table->text('content');
    $table->string('excerpt', 500)->nullable();
    $table->string('featured_image')->nullable();
    $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
    $table->timestamp('published_at')->nullable();
    $table->timestamps();

    $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

    $table->index(['company_id', 'status']);
});
