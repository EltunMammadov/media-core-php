<?php

function router_init()
{
    return [];
}

function router_add(&$routes, string $method = 'GET', string $uri = '/', string|callable $controller): void
{
    $routes[] = [
        'method' => $method,
        'uri' => $uri,
        'controller' => $controller
    ];
}

function router_run(&$routes): void
{
    $current_route = null;

    $path = $_SERVER['PATH_INFO'] ?? $_SERVER['REQUEST_URI'];

    foreach ( $routes as $route ) {
        if ( $route['uri'] ===  $path && $route['method'] === $_SERVER['REQUEST_METHOD'] ) {
            $current_route = $route;
            break;
        }
    }

    if ( is_null($current_route) ) {
        echo "404";
        return;
    }
    
    if ( !is_callable($current_route['controller']) ) {
        echo "controller cagirila bilmir";
        return;
    }
    $current_route['controller']();
}