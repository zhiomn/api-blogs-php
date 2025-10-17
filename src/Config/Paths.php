<?php
// src/Config/Paths.php - Fonte Única da Verdade para caminhos de diretórios.

// Define o caminho raiz da aplicação (a pasta 'editora_api_boilerplate/')
define('ROOT_PATH', dirname(__DIR__, 2));

// Define outros caminhos importantes baseados na raiz.
define('SRC_PATH', ROOT_PATH . '/src');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('CONFIG_PATH', SRC_PATH . '/Config');
define('CORE_PATH', SRC_PATH . '/Core');
define('CONTROLLERS_PATH', SRC_PATH . '/Controllers');
define('MODELS_PATH', SRC_PATH . '/Models');
define('FUNCTIONS_PATH', SRC_PATH . '/Functions');
