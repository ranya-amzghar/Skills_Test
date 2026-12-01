<?php

require_once __DIR__ . '/BaseService.php';
require_once dirname(__DIR__) . '/models/Article.php';

class ArticleService extends BaseService
{
    private Article $article;

    public function __construct()
    {
        $this->article = new Article();
    }

    // LIST ARTICLES
    public function listerArticles(): array
    {
        return $this->article->afficherTous();
    }

    // GET ARTICLE
    public function obtenirArticle(int $id): array|false
    {
        return $this->article->afficherParId($id);
    }

    // ADD ARTICLE
    public function ajouterArticle(array $input): array
    {
        $titre = trim($input['titre'] ?? '');
        $contenu = trim($input['contenu'] ?? '');
        $sectionId = filter_var(
            $input['section_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $this->validateRequired([
            $titre,
            $contenu
        ]);

        if ($sectionId === false || $sectionId === null || $sectionId < 1) {
            throw new InvalidArgumentException(
                "Section invalide"
            );
        }

        $this->article->ajouter(
            $titre,
            $contenu,
            $sectionId
        );

        return [
            'success' => true,
            'message' => 'Article ajouté avec succès'
        ];
    }
}
?>