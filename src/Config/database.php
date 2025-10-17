<?php
// src/Config/database.php - Credenciais de conexão com os bancos de dados.

return [
    'principal' => [
        'host' => 'localhost',
        'dbname' => 'your_db_name', // <-- ATUALIZE AQUI
        'user' => 'your_db_user',    // <-- ATUALIZE AQUI
        'pass' => 'your_db_password',      // <-- ATUALIZE AQUI
        'charset' => 'utf8mb4'
    ],
    // A conexão 'legado' pode ser mantida ou removida se não for usada.
    'legado' => [
        'host' => 'ip_do_outro_banco',
        'dbname' => 'sistema_legado',
        'user' => 'user_legado',
        'pass' => 'outra_senha',
        'charset' => 'utf8'
    ]
];
