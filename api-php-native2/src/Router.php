<?php
namespace Src;

class Router
{
    private array $routes = [];

    // Tambah route
    public function add(string $method, string $pattern, $callback)
    {
        $this->routes[$method][$pattern] = $callback;
    }

    // Jalankan router
    public function dispatch(string $method, string $uri)
    {
        if (!isset($this->routes[$method])) {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method Not Allowed']);
            return;
        }

        foreach ($this->routes[$method] as $pattern => $callback) {
            if (preg_match("#^$pattern$#", $uri, $matches)) {
                if (is_callable($callback)) {
                    return $callback($matches);
                } elseif (is_array($callback)) {
                    [$controller, $function] = $callback;
                    return call_user_func([$controller, $function]);
                }
            }
        }

        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Not Found']);
    }
}
