<?php
//Controller (routes)

class TechnologieController {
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
                    $data = ['nom' => $_POST['nom']];
                    $this->manager->insert($data);
                    header('Location: ?section=technologies&action=list');
                    exit;
                } else {
                    return $this->viewer->showForm();
                }

            case 'edit':
                $id = $_GET['id'] ?? null;
                if (!$id) {
                    header('Location: ?section=technologies&action=list');
                    exit;
                }
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $data = ['nom' => $_POST['nom']];
                    $this->manager->update($id, $data);
                    header('Location: ?section=technologies&action=list');
                    exit;
                } else {
                    $tech = $this->manager->find($id);
                    return $this->viewer->showForm($tech);
                }

            case 'delete':
                // Suppression uniquement par formulaire POST (jeton CSRF vérifié dans admin/index.php)
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
                    $this->manager->delete((int) $_POST['id']);
                }
                header('Location: ?section=technologies&action=list');
                exit;

            case 'list':
            default:
                $techs = $this->manager->findAll();
                return $this->viewer->showList($techs);
        }
    }
}
