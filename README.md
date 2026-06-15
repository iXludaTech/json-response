# json-response

A modern PHP library for structured JSON API responses. Built with **PHP 8.2+** features — enums, typed properties, named arguments, and static factory methods.

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

---

## Installation

```bash
composer require ixluda-tech/json-response
```

## Quick Start

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use IxludaTech\ResponseClass\JsonResponse;

// Successful response (200)
JsonResponse::ok(
    data: ['id' => 1, 'name' => 'Jane Doe'],
    message: 'User found'
)->send();
```

**Output:**

```json
{
    "status": 200,
    "statusText": "OK",
    "message": "User found",
    "data": {
        "id": 1,
        "name": "Jane Doe"
    }
}
```

## Response Format

Every response follows a consistent structure:

| Key          | Type            | Description                          |
|--------------|-----------------|--------------------------------------|
| `status`     | `int`           | HTTP status code                     |
| `statusText` | `string`        | Human-readable status label          |
| `message`    | `string\|null`  | Optional response message            |
| `data`       | `array\|object` | Optional payload (omitted when empty) |

## Usage

### Static Factory Methods

| Method                    | HTTP Code | Description              |
|---------------------------|-----------|--------------------------|
| `JsonResponse::ok()`      | 200       | Success                  |
| `JsonResponse::created()` | 201       | Resource created         |
| `JsonResponse::accepted()`| 202       | Request accepted         |
| `JsonResponse::noContent()`| 204      | No content               |
| `JsonResponse::badRequest()`| 400     | Bad request              |
| `JsonResponse::unauthorized()`| 401   | Unauthorized             |
| `JsonResponse::forbidden()`| 403      | Forbidden                |
| `JsonResponse::notFound()`| 404       | Not found                |
| `JsonResponse::conflict()`| 409       | Conflict                 |
| `JsonResponse::unprocessable()`| 422  | Unprocessable entity     |
| `JsonResponse::tooManyRequests()`| 429| Too many requests        |
| `JsonResponse::serverError()`| 500    | Internal server error    |
| `JsonResponse::serviceUnavailable()`| 503 | Service unavailable    |

Example:

```php
JsonResponse::notFound('User does not exist')->send();
```

### Raw Constructor

For full control, use the constructor directly:

```php
new JsonResponse(
    status: 429,
    message: 'Rate limit exceeded',
    data: ['retryAfter' => 60],
    headers: ['X-RateLimit-Reset' => '3600'],
)->send();
```

The `status` parameter accepts an `int` or an `HttpStatus` enum value.

### Without Sending — Get the JSON String

Use `toJson()` or `toArray()` when you need to integrate with a framework or build a response manually:

```php
$json  = JsonResponse::ok($data)->toJson();   // string
$array = JsonResponse::ok($data)->toArray();   // array
```

The class also implements `__toString`:

```php
echo JsonResponse::ok($data); // outputs JSON string
```

### Custom HTTP Headers

Pass custom headers as the fourth constructor argument:

```php
new JsonResponse(
    status: 201,
    message: 'Created',
    data: $resource,
    headers: [
        'Location' => '/api/users/42',
        'X-Request-Id' => 'abc-123',
    ],
)->send();
```

### Using the HttpStatus Enum

```php
use IxludaTech\ResponseClass\HttpStatus;

new JsonResponse(HttpStatus::CREATED, 'User registered');
```

Helper methods on the enum:

```php
HttpStatus::OK->value;        // 200
HttpStatus::OK->label();      // "OK"
HttpStatus::NOT_FOUND->isClientError();  // true
HttpStatus::OK->isSuccess();             // true
HttpStatus::SERVER_ERROR->isServerError(); // true
```

## API Reference

### `JsonResponse` — Static Methods

```php
JsonResponse::ok(mixed $data = [], ?string $message = null): self
JsonResponse::created(mixed $data = [], ?string $message = 'Created'): self
JsonResponse::accepted(mixed $data = [], ?string $message = 'Accepted'): self
JsonResponse::noContent(?string $message = 'No Content'): self
JsonResponse::badRequest(mixed $message = 'Bad Request', array $data = []): self
JsonResponse::unauthorized(mixed $message = 'Unauthorized', array $data = []): self
JsonResponse::forbidden(mixed $message = 'Forbidden', array $data = []): self
JsonResponse::notFound(mixed $message = 'Not Found', array $data = []): self
JsonResponse::conflict(mixed $message = 'Conflict', array $data = []): self
JsonResponse::unprocessable(mixed $message = 'Unprocessable Entity', array $data = []): self
JsonResponse::tooManyRequests(mixed $message = 'Too Many Requests', array $data = []): self
JsonResponse::serverError(mixed $message = 'Internal Server Error', array $data = []): self
JsonResponse::serviceUnavailable(mixed $message = 'Service Unavailable', array $data = []): self
```

### `JsonResponse` — Constructor

```php
new JsonResponse(
    HttpStatus|int $status = HttpStatus::OK,
    mixed $message = null,
    array $data = [],
    array $headers = [],
    int $jsonOptions = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
)
```

### `JsonResponse` — Instance Methods

| Method                         | Returns    | Description                          |
|--------------------------------|------------|--------------------------------------|
| `getStatusCode()`              | `int`      | HTTP status code                     |
| `getStatusLabel()`             | `string`   | Human-readable status text           |
| `toArray()`                    | `array`    | Response as associative array        |
| `toJson()`                     | `string`   | Response as JSON string              |
| `send()`                       | `never`    | Sends headers + body and exits       |

### `HttpStatus` — Enum Cases

`OK` (200), `CREATED` (201), `ACCEPTED` (202), `NO_CONTENT` (204), `RESET_CONTENT` (205), `PARTIAL_CONTENT` (206), `MULTIPLE_CHOICES` (300), `MOVED_PERMANENTLY` (301), `FOUND` (302), `NOT_MODIFIED` (304), `BAD_REQUEST` (400), `UNAUTHORIZED` (401), `PAYMENT_REQUIRED` (402), `FORBIDDEN` (403), `NOT_FOUND` (404), `METHOD_NOT_ALLOWED` (405), `NOT_ACCEPTABLE` (406), `CONFLICT` (409), `GONE` (410), `UNPROCESSABLE_ENTITY` (422), `TOO_MANY_REQUESTS` (429), `INTERNAL_SERVER_ERROR` (500), `NOT_IMPLEMENTED` (501), `BAD_GATEWAY` (502), `SERVICE_UNAVAILABLE` (503), `GATEWAY_TIMEOUT` (504).

## Framework Integration

### Laravel

```php
return response()->json(
    JsonResponse::ok($data)->toArray(),
    JsonResponse::ok($data)->getStatusCode()
);
```

### Symfony

```php
return new JsonResponse(
    JsonResponse::ok($data)->toArray(),
    JsonResponse::ok($data)->getStatusCode()
);
```

## Development

```bash
composer test
```

## License

[MIT](LICENSE) &mdash; &copy; 2024 [iXluda-Tech](https://github.com/iXludaTech)
