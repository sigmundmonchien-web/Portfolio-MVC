<?php

// Chemin ABSOLU vérifié
$uploaderPath = __DIR__ . '/../../model/FileUploader.php';

// Debug super important 
if (!file_exists($uploaderPath)) {
    die("ERREUR : FileUploader.php introuvable.");
}

require_once $uploaderPath;


class ProjectController {
    private $manager; //gère les requêtes SQL
    private $viewer;//affiche les données avec SB Admin

    public function __construct($manager, $viewer) { //reçoit un ProjectManager et un ProjectVieweret les stocke.
        $this->manager = $manager;
        $this->viewer = $viewer;
    }

    public function handleRequest() { //lit url pour connaitre l'action demandée et affiche par défaut liste
        $action = $_GET['action'] ?? 'list';

        switch ($action) {

            case 'create':
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'titre' => $_POST['titre'],
            'description' => $_POST['description'],
            'date' => $_POST['date'],
            'image' => '' // Initialisation vide
        ];

        $technologies = $_POST['technologies'] ?? [];

        // Gestion de l'upload seulement si un fichier est envoyé
        if (!empty($_FILES['image']['name'])) {
            $uploader = new FileUploader('image');
            $imagePath = $uploader->save('uploads');

            if (!$imagePath) {
                $techs = $this->manager->getAllTechnologies();
                $html = "<div class='alert alert-danger'>Erreur lors de l'upload : " . $uploader->getError() . "</div>";
                $html .= $this->viewer->showForm(null, $techs);
                return $html;
            }
            $data['image'] = $imagePath;// Chemin relatif du fichier
        }

        $this->manager->insert($data, $technologies);// insérer dans la bd puis retour liste
        header('Location: ?action=list');
        exit;
    } else {
        $techs = $this->manager->getAllTechnologies();
        return $this->viewer->showForm(null, $techs);
    }

case 'edit':
    $id = $_GET['id'] ?? null;
    if (!$id) {
        header('Location: ?action=list');
        exit;
    }

    $project = $this->manager->find($id);
    if (!$project) {
        header('Location: ?action=list');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'titre' => $_POST['titre'],
            'description' => $_POST['description'],
            'date' => $_POST['date'],
            'image' => $project['image'] // On garde l'ancienne image par défaut
        ];

        $technologies = $_POST['technologies'] ?? [];

        // Gestion de l'upload seulement si un nouveau fichier est envoyé
        if (!empty($_FILES['image']['name'])) {
            $uploader = new FileUploader('image');
            $newImagePath = $uploader->save('uploads');

            if (!$newImagePath) {
                $techs = $this->manager->getAllTechnologies();
                $html = "<div class='alert alert-danger'>Erreur lors de l'upload : " . $uploader->getError() . "</div>";
                $html .= $this->viewer->showForm($project, $techs);
                return $html;
            }

            // Suppression de l'ancienne image si elle existe
            if (!empty($project['image']) && file_exists('uploads/' . $project['image'])) {
                unlink('uploads/' . $project['image']);
            }

            $data['image'] = $newImagePath;
        }

        $this->manager->update($id, $data, $technologies);
        header('Location: ?action=list');
        exit;
    } else {
        $techs = $this->manager->getAllTechnologies();
        return $this->viewer->showForm($project, $techs);
    }

            case 'delete':
                // Suppression uniquement par formulaire POST (jeton CSRF vérifié dans admin/index.php)
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
                    $project = $this->manager->find((int) $_POST['id']);
                    if (!empty($project['image']) && file_exists('uploads/' . $project['image'])) {
                        unlink('uploads/' . $project['image']);
                    }
                    $this->manager->delete((int) $_POST['id']);
                }
                header('Location: ?action=list');
                exit;

            case 'list':
            default:
                $projects = $this->manager->findAll();
                return $this->viewer->showList($projects);
        }
    }
}
