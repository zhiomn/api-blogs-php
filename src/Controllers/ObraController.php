<?php
// src/Controllers/ObraController.php - Orquestra as requisições para o recurso 'Obra'.

// Carrega manualmente o Model necessário.
require_once MODELS_PATH . '/ObraModel.php';

class ObraController {

    private $dbConnection;
    private $obraModel;

    public function __construct() {
        // Pega a configuração do banco de dados a partir do arquivo central.
        $dbConfig = require CONFIG_PATH . '/database.php';
        
        // Pede a conexão 'principal' para a classe Database.
        $this->dbConnection = Database::getConnection($dbConfig['principal']);
        
        // Injeta a conexão no Model.
        $this->obraModel = new ObraModel($this->dbConnection);
    }

    public function listarTodas() {
        try {
            $obras = $this->obraModel->findAll();
            Response::json($obras);
        } catch (Exception $e) {
            Response::json(['erro' => 'Erro interno ao buscar obras.', 'detalhes' => $e->getMessage()], 500);
        }
    }

    public function buscarPorId($id) {
        try {
            // Validação simples do ID
            $obraId = filter_var($id, FILTER_VALIDATE_INT);
            if ($obraId === false) {
                Response::json(['erro' => 'ID da obra inválido.'], 400);
            }

            $obra = $this->obraModel->findById($obraId);

            if (!$obra) {
                Response::json(['erro' => 'Obra não encontrada.'], 404);
            }

            Response::json($obra);

        } catch (Exception $e) {
            Response::json(['erro' => 'Erro interno ao buscar a obra.', 'detalhes' => $e->getMessage()], 500);
        }
    }
}
