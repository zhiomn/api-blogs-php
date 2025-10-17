<?php
// src/Models/ObraModel.php - Contém toda a lógica de acesso a dados para a tabela 'Obra'.

class ObraModel {
    private $pdo;

    // Recebe a conexão PDO via injeção de dependência.
    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Busca todas as obras publicadas.
     * @return array
     */
    public function findAll(): array {
        $query = "SELECT id, nome, tipo, ano, mes, dia 
                  FROM Obra 
                  WHERE rascunho = '' OR rascunho IS NULL
                  ORDER BY ano DESC, mes DESC, dia DESC";
        $stm = $this->pdo->query($query);
        return $stm->fetchAll();
    }

    /**
     * Busca uma obra específica pelo seu ID.
     * @param int $id
     * @return mixed - Retorna um array com os dados da obra ou false se não encontrar.
     */
    public function findById(int $id) {
        $query = "SELECT * FROM Obra WHERE id = ? AND (rascunho = '' OR rascunho IS NULL)";
        $stm = $this->pdo->prepare($query);
        $stm->execute([$id]);
        return $stm->fetch();
        
        // Lembre-se: a lógica completa para buscar participantes, fontes, etc.,
        // seria adicionada aqui, como no seu arquivo original.
    }
}
