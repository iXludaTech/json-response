<?php

namespace IxludaTech\ResponseClass;

class JsonResponse
{
    private const JSON_OPTIONS = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR;

    public function __construct(
        private readonly HttpStatus|int  $status = HttpStatus::OK,
        private readonly mixed           $message = null,
        private readonly array           $data = [],
        private readonly array           $headers = [],
        private readonly int             $jsonOptions = self::JSON_OPTIONS,
    ) {}

    public static function ok(mixed $data = [], ?string $message = null): self
    {
        return new self(HttpStatus::OK, $message, $data);
    }

    public static function created(mixed $data = [], ?string $message = 'Created'): self
    {
        return new self(HttpStatus::CREATED, $message, $data);
    }

    public static function accepted(mixed $data = [], ?string $message = 'Accepted'): self
    {
        return new self(HttpStatus::ACCEPTED, $message, $data);
    }

    public static function noContent(?string $message = 'No Content'): self
    {
        return new self(HttpStatus::NO_CONTENT, $message);
    }

    public static function badRequest(mixed $message = 'Bad Request', array $data = []): self
    {
        return new self(HttpStatus::BAD_REQUEST, $message, $data);
    }

    public static function unauthorized(mixed $message = 'Unauthorized', array $data = []): self
    {
        return new self(HttpStatus::UNAUTHORIZED, $message, $data);
    }

    public static function forbidden(mixed $message = 'Forbidden', array $data = []): self
    {
        return new self(HttpStatus::FORBIDDEN, $message, $data);
    }

    public static function notFound(mixed $message = 'Not Found', array $data = []): self
    {
        return new self(HttpStatus::NOT_FOUND, $message, $data);
    }

    public static function unprocessable(mixed $message = 'Unprocessable Entity', array $data = []): self
    {
        return new self(HttpStatus::UNPROCESSABLE_ENTITY, $message, $data);
    }

    public static function conflict(mixed $message = 'Conflict', array $data = []): self
    {
        return new self(HttpStatus::CONFLICT, $message, $data);
    }

    public static function tooManyRequests(mixed $message = 'Too Many Requests', array $data = []): self
    {
        return new self(HttpStatus::TOO_MANY_REQUESTS, $message, $data);
    }

    public static function serverError(mixed $message = 'Internal Server Error', array $data = []): self
    {
        return new self(HttpStatus::INTERNAL_SERVER_ERROR, $message, $data);
    }

    public static function serviceUnavailable(mixed $message = 'Service Unavailable', array $data = []): self
    {
        return new self(HttpStatus::SERVICE_UNAVAILABLE, $message, $data);
    }

    public function getStatusCode(): int
    {
        return $this->status instanceof HttpStatus ? $this->status->value : $this->status;
    }

    public function getStatusLabel(): string
    {
        if ($this->status instanceof HttpStatus) {
            return $this->status->label();
        }

        return match (true) {
            $this->status >= 200 && $this->status < 300 => 'Success',
            $this->status >= 300 && $this->status < 400 => 'Redirect',
            $this->status >= 400 && $this->status < 500 => 'Client Error',
            $this->status >= 500 => 'Server Error',
            default => 'Unknown',
        };
    }

    public function toArray(): array
    {
        $response = [
            'status' => $this->getStatusCode(),
            'statusText' => $this->getStatusLabel(),
        ];

        if ($this->message !== null) {
            $response['message'] = $this->message;
        }

        if ($this->data !== []) {
            $response['data'] = $this->data;
        }

        return $response;
    }

    public function toJson(): string
    {
        return json_encode($this->toArray(), $this->jsonOptions);
    }

    public function send(): never
    {
        foreach ($this->headers as $key => $value) {
            header("$key: $value");
        }

        header('Content-Type: application/json; charset=utf-8');
        http_response_code($this->getStatusCode());
        echo $this->toJson();
        exit;
    }

    public function __toString(): string
    {
        return $this->toJson();
    }

    public function __debugInfo(): array
    {
        return $this->toArray();
    }
}
