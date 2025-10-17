<?php
// bootstrap.php - Prepara o ambiente da aplicação.

// Define os cabeçalhos padrão e configurações de erro.
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
error_reporting(E_ALL);
ini_set('display_errors', 1); // Desative em produção por segurança

// 1. Carrega as constantes de caminhos, a base de tudo.
// O caminho para Paths.php é o único que precisa ser fixo.
require_once __DIR__ . '/src/Config/Paths.php';

// 2. Usando as constantes, carrega o resto da configuração e as classes do núcleo.
require_once CONFIG_PATH . '/AppConstants.php';
require_once FUNCTIONS_PATH . '/helpers.php';
require_once CORE_PATH . '/Response.php';
require_once CORE_PATH . '/Database.php';
require_once CORE_PATH . '/Router.php';

// O ambiente está pronto. O controle agora passará para o index.php.
