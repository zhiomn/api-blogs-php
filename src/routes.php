<?php
// src/routes.php - Definição central de todas as rotas da API.
// VERSÃO ATUALIZADA para URLs baseadas em subdomínio na raiz.

return [
    // ROTAS MAIS ESPECÍFICAS PRIMEIRO
    // -----------------------------------------------------------------
    
    // Rota para buscar todas as páginas de um blog específico
    // Exemplo: GET /julio/pages
    [HttpMethods::GET, '/{subdomain}/pages', 'PageController', 'getPagesForBlog'],
    
    // Rota para buscar os posts que devem aparecer na home de um blog
    // Exemplo: GET /julio/posts
    [HttpMethods::GET, '/{subdomain}/posts', 'PageController', 'getHomepagePosts'],

    // Rota para buscar uma página/post específico pelo seu slug
    // Exemplo: GET /julio/pages/first-post
    [HttpMethods::GET, '/{subdomain}/pages/{slug}', 'PageController', 'getPageBySlug'],


    // ROTA MAIS GENÉRICA POR ÚLTIMO
    // -----------------------------------------------------------------
    // Esta rota deve ser a ÚLTIMA rota que começa com {subdomain},
    // porque ela corresponderá a qualquer coisa na primeira parte da URL 
    // (como /julio), e queremos dar a chance às rotas mais específicas 
    // (como /julio/pages) de serem encontradas primeiro.

    // Rota para buscar os dados principais de um blog
    // Exemplo: GET /julio
    [HttpMethods::GET, '/{subdomain}', 'BlogController', 'getBlogBySubdomain'],
];
