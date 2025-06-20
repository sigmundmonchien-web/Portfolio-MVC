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
                if (isset($_GET['id'])) {
                    $this->manager->delete((int)$_GET['id']);
                }
                header('Location: ?section=messages&action=list');
                exit;

            case 'list':
            default:
                $messages = $this->manager->findAll();
                return $this->viewer->showList($messages);

            case 'show':
               $id = $_GET['id'] ?? null;
               if ($id) {
               $msg = $this->manager->find($id);
               return $this->viewer->showMessage($msg);
              } else {
              header('Location: ?section=messages&action=list');
              exit;
    }
    
        }
    }
}
