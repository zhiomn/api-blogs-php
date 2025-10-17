<?php
// src/Core/Database.php - Gerenciador de Conexões com o Banco de Dados.

class Database {
    private static $connections = [];

    // Previne a instanciação da classe.
    private function __construct() {}

    /**
     * Obtém uma conexão PDO. Cria uma se não existir.
     * @param array $config - O array de configuração para esta conexão.
     * @return PDO
     */
    public static function getConnection(array $config): PDO {
        $connectionKey = $config['host'] . $config['dbname'];

        if (!isset(self::$connections[$connectionKey])) {
            $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$connections[$connectionKey] = new PDO($dsn, $config['user'], $config['pass'], $options);
            } catch (PDOException $e) {
                // Em um cenário real, logue este erro em vez de exibi-lo.
                throw new PDOException($e->getMessage(), (int)$e->getCode());
            }
        }

        return self::$connections[$connectionKey];
    }
}
