<?php declare(strict_types=1);

require_once __DIR__ . '/../src/Response.php';
require_once __DIR__ . '/../src/Request.php';
require_once __DIR__ . '/../src/Kernel.php';
require_once __DIR__ . '/../src/routes.php';

function createKernel(string $version, \Closure $onError): Kernel {
    return new Kernel(
        new Response(),
        routes($version),
        $onError,
    );
}