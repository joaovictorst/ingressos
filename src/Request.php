<?php declare(strict_types=1);

class Request
{
    private function __construct(
        private string $path,
        private array $queryParams,
    ) {}

    public function getPath(): string
    {
        return $this->path;
    }

    public function getQueryParams(): array
    {
        return $this->queryParams;
    }

    public static function capture(array $server): self
    {
        $uri = $server['REQUEST_URI'] ?? '/';
        $path = explode('?', $uri, 2)[0];
        parse_str($server['QUERY_STRING'] ?? '', $params);
        return new self($path, $params);
    }
}
