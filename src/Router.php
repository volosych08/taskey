<?php

namespace Framework;

use phpDocumentor\Reflection\Types\Resource_;

class Router
{

    /**
     * @var string[]
     */
    public array $Route;

    public function __construct()
    {
    }

    public function dispatch(Request $request): Response
    {
        return 400;
    }

    public function addRoute(method $method, path $path, string $return): void
    {

    }
}