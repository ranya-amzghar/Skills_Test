<?php

require_once dirname(__DIR__) . '/services/ArticleService.php';

class ArticleController
{
    private ArticleService $service;

    public function __construct()
    {
        $this->service = new ArticleService();
    }

    // GET /articles
    public function index(): void
    {
        echo json_encode(
            $this->service->listerArticles()
        );
    }

    // GET /articles/{id}
    public function show(int $id): void
    {
        $article = $this->service->obtenirArticle($id);

        if ($article === false) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Article introuvable'
            ]);
            return;
        }

        echo json_encode($article);
    }

    // POST /articles
    public function store(): void
    {
        $input = json_decode(
            file_get_contents('php://input'),
            true
        );

        if (!is_array($input)) {
            throw new InvalidArgumentException(
                "Données JSON invalides"
            );
        }

        http_response_code(201);

        echo json_encode(
            $this->service->ajouterArticle($input)
        );
    }
}
?>