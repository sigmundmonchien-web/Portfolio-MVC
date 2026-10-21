<?php

class MessageController {
    private MessageManager $manager;
    private MessageViewer $viewer;

    public function __construct($manager, $viewer) {
        $this->manager = $manager;
        $this->viewer = $viewer;
    }

    public function handleRequest(): string {
        $action = $_GET['action'] ?? 'list';

        switch ($action) {
            case 'delete':
                // Suppression uniquement par formulaire POST (jeton CSRF vérifié dans admin/index.php)
                if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
                    $this->manager->delete((int) $_POST['id']);
                }
                header('Location: ?section=messages&action=list');
                exit;

            case 'list':
            default:
                $messages = $this->manager->findAll();
                return $this->viewer->showList($messages);

            case 'show':
                $msg = $this->manager->find((int) ($_GET['id'] ?? 0));
                if (!$msg) {
                    header('Location: ?section=messages&action=list');
                    exit;
                }
                return $this->viewer->showMessage($msg);
    
        }
    }
}
