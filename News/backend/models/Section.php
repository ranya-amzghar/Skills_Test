<?php

require_once __DIR__ . '/DAO.php';

class Section extends DAO
{
    // GET ALL SECTIONS
    public function afficherTous(): array
    {
        return $this->findAll('sections');
    }

    // GET SECTION BY ID
    public function afficherParId(int $id): array|false
    {
        return $this->findById('sections', $id);
    }

    // ADD SECTION
    public function ajouter(
        string $nom,
        string $description,
        string $couleur,
        string $icone
    ): bool {

        $sql = "INSERT INTO sections
                (nom, description, couleur, icone)
                VALUES (?, ?, ?, ?)";

        return $this->insert($sql, [
            $nom,
            $description,
            $couleur,
            $icone
        ]);
    }
}
?>