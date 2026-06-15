<?php

require_once __DIR__ . '/vendor/autoload.php';

use IxludaTech\ResponseClass\JsonResponse;

// Basic usage — static factory methods
JsonResponse::ok(
    data: ['name' => 'Jane Doe', 'role' => 'Developer'],
    message: 'User retrieved successfully'
)->send();

// Created response
// JsonResponse::created(
//     data: ['id' => 42, 'name' => 'New Project'],
//     message: 'Project created'
// )->send();

// Error response
// JsonResponse::badRequest('Validation failed', [
//     'errors' => ['email' => 'The email field is required.']
// ])->send();

// Custom status with raw constructor
// new JsonResponse(
//     status: 429,
//     message: 'Rate limit exceeded',
//     data: ['retryAfter' => 60],
//     headers: ['X-RateLimit-Reset' => '3600'],
// )->send();

// Get JSON string without sending
// $json = JsonResponse::notFound('User not found')->toJson();
