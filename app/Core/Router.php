<?php
namespace App\Core;

/**
 * Roteador mínimo: associa método + padrão de URL a um callable.
 * Padrões aceitam {id} (número) e {slug} (texto).
 */
class Router
{
    private $routes = [];

    public function get($pattern, $handler) { $this->add('GET', $pattern, $handler); }
    public function post($pattern, $handler) { $this->add('POST', $pattern, $handler); }

    public function add($method, $pattern, $handler)
    {
        $regex = preg_replace(['~\{id\}~', '~\{slug\}~'], ['(\d+)', '([a-z0-9\-]+)'], rtrim($pattern, '/'));
        $this->routes[] = [$method, '~^' . ($regex === '' ? '' : $regex) . '/?$~', $handler];
    }

    /** Retorna true se alguma rota atendeu. */
    public function dispatch($method, $path)
    {
        foreach ($this->routes as $r) {
            if ($r[0] === $method && preg_match($r[1], $path, $m)) {
                array_shift($m);
                call_user_func_array($r[2], $m);
                return true;
            }
        }
        return false;
    }
}
