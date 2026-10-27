<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Core\View;

/*
 * Base commune des contrôleurs de l'admin.
 * Chaque contrôleur reçoit l'action demandée (?action=...) et renvoie le HTML de la page.
 * Le jeton CSRF des POST est déjà vérifié par public/admin/index.php.
 */
abstract class AdminController
{
    abstract public function handle(string $action): string;

    protected function render(string $template, array $data = []): string
    {
        return View::render('admin/' . $template, $data, 'admin/layout');
    }

    // Après un POST réussi, on redirige (Post/Redirect/Get : pas de double envoi au F5)
    protected function redirect(string $section, ?string $flash = null): never
    {
        if ($flash !== null) {
            $_SESSION['flash'] = $flash;
        }
        header('Location: ?section=' . $section);
        exit;
    }

    // Les actions qui modifient des données n'acceptent que le POST
    protected function requirePost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Méthode non autorisée.');
        }
    }

    protected function idFromQuery(): int
    {
        return (int) ($_GET['id'] ?? 0);
    }

    protected function idFromPost(): int
    {
        return (int) ($_POST['id'] ?? 0);
    }

    // Liste d'identifiants envoyée par des cases à cocher (technologies[])
    protected function idsFromPost(string $field): array
    {
        $ids = $_POST[$field] ?? [];
        return is_array($ids) ? array_values(array_filter(array_map('intval', $ids))) : [];
    }

    protected function postString(string $field): string
    {
        $value = $_POST[$field] ?? '';
        return is_string($value) ? trim($value) : '';
    }

    // Texte optionnel : chaîne vide → null (stocké NULL en base)
    protected function postOptional(string $field): ?string
    {
        $value = $this->postString($field);
        return $value === '' ? null : $value;
    }

    // Ordre d'affichage : entier entre 0 et 999, 0 par défaut
    protected function postOrder(string $field = 'ordre'): ?int
    {
        $value = $this->postString($field);
        if ($value === '') {
            return 0;
        }
        return ctype_digit($value) && (int) $value <= 999 ? (int) $value : null;
    }

    // Lien optionnel : vide, ou adresse http(s) valide
    protected static function isValidUrl(?string $url): bool
    {
        return $url === null
            || (filter_var($url, FILTER_VALIDATE_URL) !== false
                && in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)
                && mb_strlen($url) <= 255);
    }
}
