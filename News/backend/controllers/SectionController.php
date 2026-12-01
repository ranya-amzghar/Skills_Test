<?php

require_once dirname(__DIR__) . '/services/SectionService.php';

class SectionController
{
    private SectionService $service;

    public function __construct()
    {
        $this->service = new SectionService();
    }

    // GET /sections
    public function index(): void
    {
        echo json_encode(
            $this->service->listerSections()
        );
    }

    // GET /sections/{id}
    public function show(int $id): void
    {
        $section = $this->service->obtenirSection($id);

        if ($section === false) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Section introuvable'
            ]);
            return;
        }

        echo json_encode($section);
    }

    // POST /sections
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
            $this->service->ajouterSection($input)
        );
    }
}
?>