<?php declare(strict_types=1);

class Response
{
    private const CONTENT_TYPE = 'Content-Type: application/json';
    private const HTTP_SUCCESS = 200;
    private const HTTP_NOT_FOUND = 404;
    private const HTTP_INTERNAL_SERVER_ERROR = 500;

    private int $status;
    private string $body;

    public function handle(?string $body): self {
        if ($body === null) {
            return $this->make(self::HTTP_NOT_FOUND, json_encode(['error' => 'Not found']));
        }
        return $this->make(self::HTTP_SUCCESS, $body);
    }

    public function send(): void {
        header(self::CONTENT_TYPE);
        http_response_code($this->status);
        echo $this->body;
    }

    private function make(int $status, string $body): self {
        $this->status = $status;
        $this->body = $body;
        return $this;
    }
}
