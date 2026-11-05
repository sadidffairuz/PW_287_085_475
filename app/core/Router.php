<?php
/** Router sederhana: mencocokkan method + path ke "Controller@method". */
class Router
{
    private array $routes = [];

    public function get(string $pattern, string $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, string $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, string $handler): void
    {
        $regex = str_replace('{id}', '(?P<id>\d+)', $pattern);
        $regex = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $regex);
        $this->routes[] = [$method, '#^' . $regex . '$#', $handler];
    }

    public function dispatch(string $method, string $path): void
    {
        foreach ($this->routes as [$routeMethod, $regex, $handler]) {
            if ($routeMethod !== $method || !preg_match($regex, $path, $matches)) {
                continue;
            }
            $params = array_values(array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY));
            [$class, $action] = explode('@', $handler);
            (new $class())->$action(...$params);
            return;
        }
        (new ErrorController())->notFound();
    }
}
