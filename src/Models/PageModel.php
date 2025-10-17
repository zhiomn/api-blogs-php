<?php
// src/Models/PageModel.php - Lógica de dados para a tabela 'pages'.

class PageModel {
    private $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Busca todas as páginas associadas a um ID de blog.
     * @param int $blogId
     * @return array
     */
    public function findAllByBlogId(int $blogId): array {
        $query = "SELECT * FROM pages WHERE blog_id = ? ORDER BY created_at DESC";
        $stm = $this->pdo->prepare($query);
        $stm->execute([$blogId]);
        return $stm->fetchAll();
    }

    /**
     * Busca uma página específica pelo slug e ID do blog.
     * @param string $slug
     * @param int $blogId
     * @return mixed - Retorna um array com os dados da página ou false.
     */
    public function findBySlugAndBlogId(string $slug, int $blogId) {
        $query = "SELECT * FROM pages WHERE blog_id = ? AND slug = ?";
        $stm = $this->pdo->prepare($query);
        $stm->execute([$blogId, $slug]);
        return $stm->fetch();
    }

    /**
     * Busca apenas os posts marcados para aparecer na homepage.
     * @param int $blogId
     * @return array
     */
    public function findHomepagePostsByBlogId(int $blogId): array {
        $query = "SELECT id, slug, title, excerpt, page_type, created_at 
                  FROM pages 
                  WHERE blog_id = ? AND page_type = 'post' AND show_on_home = TRUE 
                  ORDER BY created_at DESC";
        $stm = $this->pdo->prepare($query);
        $stm->execute([$blogId]);
        return $stm->fetchAll();
    }
}
