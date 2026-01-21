<?php
namespace App\Core;

class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    public function get(string $path, string $handler): void
    {
        $this->routes['GET'][$this->normalize($path)] = $handler;
    }

    public function post(string $path, string $handler): void
    {
        $this->routes['POST'][$this->normalize($path)] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        //$path = parse_url($uri, PHP_URL_PATH) ?? '/';
        //$path = $this->normalize($path);

   $path = parse_url($uri, PHP_URL_PATH) ?? '/';

// Normalizar base (/SIFA)
$base = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
if ($base !== '' && $base !== '/' && strpos($path, $base) === 0) {
    $path = substr($path, strlen($base));
    if ($path === '') $path = '/';
}

$path = $this->normalize($path);
  
 
        $handler = $this->routes[$method][$path] ?? null;
        if (!$handler) {
            http_response_code(404);
            echo "404 - Ruta no encontrada: {$path}";
            return;
        }

        [$controller, $action] = explode('@', $handler);

        $controllerClass = "App\\Modules\\{$controller}\\{$controller}Controller";
        if (!class_exists($controllerClass)) {
            http_response_code(500);
            echo "Controller no existe: {$controllerClass}";
            return;
        }

        $obj = new $controllerClass();
        if (!method_exists($obj, $action)) {
            http_response_code(500);
            echo "Acción no existe: {$action}";
            return;
        }

        $obj->$action();
    }

    private function normalize(string $path): string
    {
        $path = '/' . trim($path, '/');
        return $path === '/' ? '/' : rtrim($path, '/');
    }
}
