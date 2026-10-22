<?php
declare(strict_types=1);

namespace App\Controller;

use App\Core\Csrf;
use App\Core\Throttle;
use App\Core\View;
use App\Model\CompetenceManager;
use App\Model\MessageManager;
use App\Model\ProjectManager;

/*
 * Pages du site public : index.php?page=...
 */
final class SiteController
{
    public function handle(string $page): string
    {
        return match ($page) {
            'about'     => $this->render('about', 'À propos'),
            'services'  => $this->render('services', 'Services', ['competences' => (new CompetenceManager())->findAll()]),
            'portfolio' => $this->render('portfolio', 'Portfolio', ['projects' => (new ProjectManager())->findAll()]),
            'contact'   => $this->contact(),
            default     => $this->render('home', 'Accueil'),
        };
    }

    private function render(string $template, string $title, array $data = []): string
    {
        return View::render('site/' . $template, $data + ['title' => $title, 'page' => $template], 'site/layout');
    }

    private function contact(): string
    {
        Csrf::init();
        $success = false;
        $errors  = [];
        $old     = ['nom' => '', 'email' => '', 'message' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::check();
            $old = [
                'nom'     => trim((string) ($_POST['nom'] ?? '')),
                'email'   => trim((string) ($_POST['email'] ?? '')),
                'message' => trim((string) ($_POST['message'] ?? '')),
                'website' => (string) ($_POST['website'] ?? ''),
            ];
            $throttle = new Throttle('contact', 5, 3600); // 5 messages par heure et par IP

            if ($throttle->isBlocked()) {
                $errors[] = "Trop de messages envoyés. Réessaie dans {$throttle->minutesLeft()} minutes.";
            } else {
                $errors = MessageManager::validate($old);
            }

            if (!$errors) {
                (new MessageManager())->create($old['nom'], $old['email'], $old['message']);
                $throttle->hit();
                $success = true;
                $old = ['nom' => '', 'email' => '', 'message' => ''];
            }
        }

        return $this->render('contact', 'Contact', compact('success', 'errors', 'old'));
    }
}
