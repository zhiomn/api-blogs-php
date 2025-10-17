<?php
// src/Models/BlogModel.php - Lógica de dados para a tabela 'blogs'.

class BlogModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Busca um blog pelo seu subdomínio.
     * @param string $subdomain
     * @return mixed - Retorna um array com os dados do blog ou false.
     */
    public function findBySubdomain(string $subdomain) {
        $query = "SELECT * FROM blogs WHERE subdomain = ?";
        $stm = $this->pdo->prepare($query);
        $stm->execute([$subdomain]);
        return $stm->fetch();
    }
}
