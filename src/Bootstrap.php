<?php

declare(strict_types=1);

namespace Ingressos;

class Bootstrap
{
    public static function  createKernel(string $version, \Closure $onError): Kernel
    {
        return new Kernel(
            new Response(),
            Routes::routes($version),
            $onError,
        );
    }
}
