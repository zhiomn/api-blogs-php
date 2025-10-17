<?php
// src/Controllers/PageController.php

require_once MODELS_PATH . '/BlogModel.php';
require_once MODELS_PATH . '/PageModel.php';

class PageController {
    
    private $dbConnection;

    public function __construct() {
        $dbConfig = require CONFIG_PATH . '/database.php';
        $this->dbConnection = Database::getConnection($dbConfig['principal']);
    }

    /**
     * Função auxiliar para obter o ID do blog a partir do subdomínio.
     * Encerra com erro 404 se o blog não for encontrado.
     */
    private function getBlogIdFromSubdomain(string $subdomain): int {
        $blogModel = new BlogModel($this->dbConnection);
        $blog = $blogModel->findBySubdomain($subdomain);
        if (!$blog) {
            Response::json(['erro' => "Blog com subdomínio '$subdomain' não encontrado."], 404);
        }
        return (int)$blog['id'];
    }

    public function getPagesForBlog($subdomain) {
        try {
            $blogId = $this->getBlogIdFromSubdomain($subdomain);
            $pageModel = new PageModel($this->dbConnection);
            $pages = $pageModel->findAllByBlogId($blogId);
            Response::json($pages);
        } catch (Exception $e) {
            Response::json(['erro' => 'Erro interno do servidor.', 'detalhes' => $e->getMessage()], 500);
        }
    }

    public function getHomepagePosts($subdomain) {
        try {
            $blogId = $this->getBlogIdFromSubdomain($subdomain);
            $pageModel = new PageModel($this->dbConnection);
            $posts = $pageModel->findHomepagePostsByBlogId($blogId);
            Response::json($posts);
        } catch (Exception $e) {
            Response::json(['erro' => 'Erro interno do servidor.', 'detalhes' => $e->getMessage()], 500);
        }
    }

    public function getPageBySlug($subdomain, $slug) {
        try {
            $blogId = $this->getBlogIdFromSubdomain($subdomain);
            $pageModel = new PageModel($this->dbConnection);
            $page = $pageModel->findBySlugAndBlogId($slug, $blogId);
            
            if (!$page) {
                Response::json(['erro' => "Página com slug '$slug' não encontrada neste blog."], 404);
            }
            
            Response::json($page);

        } catch (Exception $e) {
            Response::json(['erro' => 'Erro interno do servidor.', 'detalhes' => $e->getMessage()], 500);
        }
    }
}
