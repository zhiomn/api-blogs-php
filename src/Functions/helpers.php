<?php
// src/Functions/helpers.php - Funções auxiliares globais.

if (!function_exists('dd')) {
    /**
     * "Dump and Die" - Exibe o conteúdo de uma variável de forma legível e termina o script.
     * Ótimo para depuração rápida.
     * @param mixed $data - A variável a ser inspecionada.
     */
    function dd(...$data) {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
        die;
    }
}
