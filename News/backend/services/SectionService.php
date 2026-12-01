<?php

require_once __DIR__ . '/BaseService.php';
require_once dirname(__DIR__) . '/models/Section.php';

class SectionService extends BaseService
{
    private Section $section;

    public function __construct()
    {
        $this->section = new Section();
    }

    // LIST SECTIONS
    public function listerSections(): array
    {
        return $this->section->afficherTous();
    }

    // GET SECTION
    public function obtenirSection(int $id): array|false
    {
        return $this->section->afficherParId($id);
    }

    // ADD SECTION
    public function ajouterSection(array $input): array
    {
        $nom = trim($input['nom'] ?? '');
        $description = trim($input['description'] ?? '');
        $couleur = trim($input['couleur'] ?? '');
        $icone = trim($input['icone'] ?? '');

        $this->validateRequired([
            $nom,
            $description,
            $couleur,
            $icone
        ]);

        $this->validateNomLength($nom);

        $this->section->ajouter(
            $nom,
            $description,
            $couleur,
            $icone
        );

        return [
            'success' => true,
            'message' => 'Section ajoutée avec succès'
        ];
    }
}
?>