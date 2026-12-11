<?php declare(strict_types=1);

namespace Ingressos;

class Request
{
    public const METHOD_GET = 'GET';
    public const METHOD_POST = 'POST';
    public const METHOD_PUT = 'PUT';
    public const METHOD_DELETE = 'DELETE';

    /** @param array<string, string> $queryParams */
    private function __construct(
        private string $path,
        private array $queryParams,
    ) {}

    public function getPath(): string
    {
        return $this->path;
    }

    /** @return array<string, string> */
    public function getQueryParams(): array
    {
        return $this->queryParams;
    }

    /** @param array<string, mixed> $server */
    public static function capture(array $server): self
    {
        $uri = is_string($server['REQUEST_URI'] ?? null) ? $server['REQUEST_URI'] : '/';
        $path = explode('?', $uri, 2)[0];
        $qs = is_string($server['QUERY_STRING'] ?? null) ? $server['QUERY_STRING'] : '';
        parse_str($qs, $params);
        /** @var array<string, string> $params */
        return new self($path, $params);
    }
}
