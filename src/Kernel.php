<?php declare(strict_types=1);

namespace Ingressos;

class Kernel {
    
    /** @param array<string, string> $routes */
    public function __construct(
        private Response $response,
        private array $routes,
        private \Closure $onError,
    ) {}

    public function handle(Request $request): Response {
        try {
            $body = $this->routes[$request->getPath()] ?? null;
            return $this->response->handle($body);
        } catch (\Throwable $e) {
            ($this->onError)($e);
            return $this->response->handle(null);
        }
    }
}
