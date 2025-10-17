<?php
// src/Controllers/BlogController.php

require_once MODELS_PATH . '/BlogModel.php';

class BlogController {

    public function getBlogBySubdomain($subdomain) {
        try {
            $dbConfig = require CONFIG_PATH . '/database.php';
            $dbConnection = Database::getConnection($dbConfig['principal']);
            $blogModel = new BlogModel($dbConnection);

            $blog = $blogModel->findBySubdomain($subdomain);

            if (!$blog) {
                Response::json(['erro' => 'Blog não encontrado.'], 404);
            }

            Response::json($blog);

        } catch (Exception $e) {
            Response::json(['erro' => 'Erro interno do servidor.', 'detalhes' => $e->getMessage()], 500);
        }
    }
}
