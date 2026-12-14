<?php

declare(strict_types=1);

namespace Ingressos;

use Ingressos\Compartilhado\Infraestrutura\ResultRoute;

class Response
{
    private const CONTENT_TYPE = 'Content-Type: application/json';
    private const HTTP_SUCCESS = 200;
    private const HTTP_NOT_FOUND = 404;
    private const HTTP_METHOD_NOT_ALLOWED = 405;

    private int $status;
    private string $body;
    /** @var string[] */
    private array $allowedMethods = [];

    public static function fromResult(ResultRoute $result, ?string $body): self
    {
        $response = new self();

        if ($result->status === self::HTTP_METHOD_NOT_ALLOWED) {
            $response->allowedMethods = $result->allowedMethods;
            return $response->make(self::HTTP_METHOD_NOT_ALLOWED, json_encode(['error' => 'Method Not Allowed']) ?: 'Method Not Allowed');
        }

        if ($result->status === self::HTTP_NOT_FOUND || $body === null) {
            return $response->make(self::HTTP_NOT_FOUND, json_encode(['error' => 'Not found']) ?: 'Not found');
        }

        return $response->make(self::HTTP_SUCCESS, $body);
    }

    public function handle(?string $body): self
    {
        if ($body === null) {
            return $this->make(self::HTTP_NOT_FOUND, json_encode(['error' => 'Not found']) ?: 'Not found');
        }
        return $this->make(self::HTTP_SUCCESS, $body);
    }

    public function getStatus(): int { return $this->status; }

    public function send(): void
    {
        header(self::CONTENT_TYPE);
        http_response_code($this->status);

        if ($this->status === self::HTTP_METHOD_NOT_ALLOWED) {
            header('Allow: ' . implode(', ', $this->allowedMethods));
        }

        echo $this->body;
    }

    private function make(int $status, string $body): self
    {
        $this->status = $status;
        $this->body = $body;
        return $this;
    }
}
