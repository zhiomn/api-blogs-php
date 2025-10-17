<?php
// src/Core/Response.php - Classe utilitária para enviar respostas JSON padronizadas.

class Response {
    /**
     * Envia uma resposta JSON e termina o script.
     * @param mixed $data - Os dados a serem codificados em JSON.
     * @param int $statusCode - O código de status HTTP (200, 404, 500, etc.).
     */
    public static function json($data, int $statusCode = 200) {
        http_response_code($statusCode);
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
