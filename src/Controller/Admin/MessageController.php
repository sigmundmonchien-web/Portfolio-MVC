<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\MessageManager;

/*
 * Section "messages" de l'admin : lecture et suppression des messages reçus.
 */
final class MessageController extends AdminController
{
    public function __construct(
        private MessageManager $messages = new MessageManager(),
    ) {}

    public function handle(string $action): string
    {
        return match ($action) {
            'show'   => $this->show(),
            'delete' => $this->delete(),
            default  => $this->render('messages/list', [
                'title'    => 'Messages reçus',
                'messages' => $this->messages->findAll(),
            ]),
        };
    }

    private function show(): string
    {
        $message = $this->messages->find($this->idFromQuery());
        if ($message === null) {
            $this->redirect('messages');
        }
        return $this->render('messages/show', ['title' => 'Message reçu', 'message' => $message]);
    }

    private function delete(): never
    {
        $this->requirePost();
        $this->messages->delete($this->idFromPost());
        $this->redirect('messages', 'Message supprimé.');
    }
}
