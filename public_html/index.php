<?php
// public/index.php - Ponto de Entrada Único (Front Controller)

// 1. Carrega e prepara todo o ambiente da aplicação.
// O bootstrap.php está um nível acima da pasta 'public'.
require_once __DIR__ . '/../bootstrap.php';

// 2. Carrega as definições de rotas a partir de seu arquivo dedicado.
$routes = require_once SRC_PATH . '/routes.php';

// 3. Instancia o roteador.
$router = new Router();

// 4. Registra as rotas de forma programática, lendo o array de rotas.
foreach ($routes as $route) {
    // Desestrutura o array da rota nos parâmetros necessários.
    list($method, $path, $controller, $action) = $route;
    $router->add($method, $path, $controller, $action);
}

// 5. Despacha a requisição. O roteador encontrará a rota correspondente e a executará.
$router->dispatch();
