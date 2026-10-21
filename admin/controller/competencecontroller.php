<?php

class CompetenceController {
    private $manager;
    private $viewer;

    public function __construct($manager, $viewer) {
        $this->manager = $manager;
        $this->viewer = $viewer;
    }

    public function handleRequest() {
    $action = $_GET['action'] ?? 'list';


    switch ($action) {
        case 'create':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $selectedTechs = $_POST['technologies'] ?? [];
                $data = [
                    'nom'=>$_POST['nom']
                ];
                $this->manager->insert($data, $selectedTechs);
                // Rediriger sans rien retourner (OK)
                header('Location: ?section=competences&action=list');
                exit;
            } else {
                $alltechs = $this->manager->getAllTechnologies();
                return $this->viewer->showForm(null, $alltechs); //  on retourne le HTML
            }

        case 'edit':
            $id = $_GET['id'] ?? null;
            if (!$id) {
                header('Location: ?section=competences&action=list');
                exit;
            }
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $selectedTechs = $_POST['technologies'] ?? [];
                  $data = ['nom' => $_POST['nom']];
                $this->manager->update($id, $data, $selectedTechs);
                header('Location: ?section=competences&action=list');
                exit;
            } else {
                $competences = $this->manager->find($id);
                $alltechs = $this->manager->getAllTechnologies();
                return $this->viewer->showForm($competences, $alltechs); // okok
            }

        case 'delete':
            // Suppression uniquement par formulaire POST (jeton CSRF vérifié dans admin/index.php)
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
                $this->manager->delete((int) $_POST['id']);
            }
            header('Location: ?section=competences&action=list');
            exit;

        case 'list':
        default:
            $competences = $this->manager->findAll();
            return $this->viewer->showList($competences); // ok
    }
}

}

