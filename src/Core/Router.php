<?php
// src/Core/Router.php - Mapeia a URL para um Controller e o executa.

class Router {
    private $routes = [];

    public function add(string $method, string $path, string $controller, string $action) {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'action' => $action
        ];
    }

    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach ($this->routes as $route) {
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if ($requestMethod === $route['method'] && preg_match($pattern, $requestPath, $matches)) {
                $controllerName = $route['controller'];
                $actionName = $route['action'];

                $controllerFile = CONTROLLERS_PATH . '/' . $controllerName . '.php';

                if (file_exists($controllerFile)) {
                    require_once $controllerFile;

                    $controllerInstance = new $controllerName();

                    $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                    call_user_func_array([$controllerInstance, $actionName], $params);
                    return;
                }
            }
        }

        Response::json(['erro' => 'Endpoint não encontrado.'], 404);
    }
}
