<?php
declare(strict_types=1);

namespace App\Core;

/*
 * Rend un template PHP (dossier templates/) et le place dans un layout.
 *   View::render('admin/projects/list', ['projects' => $projects], 'admin/layout');
 * Dans les templates, toujours afficher les données avec e() : <?= e($project['titre']) ?>
 */
final class View
{
    public static function render(string $template, array $data = [], ?string $layout = null): string
    {
        $content = self::capture($template, $data);
        return $layout === null ? $content : self::capture($layout, $data + ['content' => $content]);
    }

    private static function capture(string $template, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require ROOT . '/templates/' . $template . '.php';
        return (string) ob_get_clean();
    }
}
