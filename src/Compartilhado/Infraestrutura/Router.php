<?php

declare(strict_types=1);

namespace Ingressos\Compartilhado\Infraestrutura;

use Ingressos\Request;

class Router
{
    /** @var array<int, array{METHOD: string, ROUTE: string, ACTION: array<int, string>}> */
    private static array $routes = [];

    private static function createRoute(string $method, string $path, string $action): void
    {
        self::$routes[] = [
            'METHOD' => $method,
            'ROUTE' => self::treatRoute($path),
            'ACTION' => explode('@', $action)
        ];
    }

    protected static function treatRoute(string $uri): string
    {
        return rtrim($uri, '/') . '/';
    }

    public static function get(string $path, string $action): void
    {
        self::createRoute(Request::METHOD_GET, $path, $action);
    }

    public static function post(string $path, string $action): void
    {
        self::createRoute(Request::METHOD_POST, $path, $action);
    }

    public static function put(string $path, string $action): void
    {
        self::createRoute(Request::METHOD_PUT, $path, $action);
    }

    public static function delete(string $path, string $action): void
    {
        self::createRoute(Request::METHOD_DELETE, $path, $action);
    }

    public function dispatch(string $url, string $method): ResultRoute
    {
        $partes = explode('?', $url, 2);
        $path = $partes[0];
        $queryString = $partes[1] ?? '';
        parse_str($queryString, $queryParams);

        return $this->verifyRoute(
            self::treatRoute($path),
            strtoupper($method),
            self::$routes,
            $queryParams
        );
    }

    /** @param array<int, array{METHOD: string, ROUTE: string, ACTION: array<int, string>}> $routes
     *  @param array<string, string> $queryParams */
    private function verifyRoute(string $url, string $method, array $routes, array $queryParams): ResultRoute
    {
        $pathFound = false;
        $allowedMethods = [];

        foreach ($routes as $route) {
            $replaced = preg_replace('/\{[\w]+\}/', '([0-9]+)', $route['ROUTE']);
            $pattern = '@^' . ($replaced ?? $route['ROUTE']) . '$@';

            preg_match_all('/\{([\w]+)\}/', $route['ROUTE'], $names);

            if (!preg_match($pattern, $url, $matches)) {
                continue;
            }

            $pathFound = true;
            $allowedMethods[] = $route['METHOD'];

            if ($route['METHOD'] !== $method) {
                continue;
            }

            array_shift($matches);
            /** @var array<string, string> $params */
            $params = array_combine($names[1], $matches) ?: [];

            return new ResultRoute(200, $route['ACTION'], $params, []);
        }

        if ($pathFound) {
            return new ResultRoute(405, null, [], $allowedMethods);
        }

        return new ResultRoute(404, null, [], []);
    }
}
