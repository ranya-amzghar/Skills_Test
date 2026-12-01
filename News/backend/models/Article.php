
<?php

require_once __DIR__ . '/DAO.php';

class Article extends DAO
{
    // GET ALL ARTICLES
    public function afficherTous(): array
    {
        return $this->findAll('articles');
    }

    // GET ARTICLE BY ID
    public function afficherParId(int $id): array|false
    {
        return $this->findById('articles', $id);
    }

    // ADD ARTICLE
    public function ajouter(
        string $titre,
        string $contenu,
        int $sectionId
    ): bool {

        $sql = "INSERT INTO articles
                (titre, contenu, section_id)
                VALUES (?, ?, ?)";

        return $this->insert($sql, [
            $titre,
            $contenu,
            $sectionId
        ]);
    }
}
?>