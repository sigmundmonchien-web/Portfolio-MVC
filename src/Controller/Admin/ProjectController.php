<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\ProjectManager;
use App\Model\TechnologyManager;
use App\Service\FileUploader;

/*
 * Section "projects" de l'admin.
 *   GET  ?section=projects                  → liste
 *   GET  ?section=projects&action=create    → formulaire vide
 *   GET  ?section=projects&action=edit&id=3 → formulaire rempli
 *   POST ?section=projects&action=save      → création ou modification
 *   POST ?section=projects&action=delete    → suppression
 */
final class ProjectController extends AdminController
{
    public function __construct(
        private ProjectManager $projects = new ProjectManager(),
        private TechnologyManager $technologies = new TechnologyManager(),
    ) {}

    public function handle(string $action): string
    {
        return match ($action) {
            'create' => $this->form(null),
            'edit'   => $this->edit(),
            'save'   => $this->save(),
            'delete' => $this->delete(),
            default  => $this->render('projects/list', [
                'title'    => 'Projets',
                'projects' => $this->projects->findAll(),
            ]),
        };
    }

    private function edit(): string
    {
        $project = $this->projects->find($this->idFromQuery());
        if ($project === null) {
            $this->redirect('projects');
        }
        return $this->form($project);
    }

    private function form(?array $project, array $errors = []): string
    {
        return $this->render('projects/form', [
            'title'        => !empty($project['id']) ? 'Modifier un projet' : 'Ajouter un projet',
            'project'      => $project,
            'technologies' => $this->technologies->findAll(),
            'errors'       => $errors,
        ]);
    }

    private function save(): string
    {
        $this->requirePost();

        $id       = $this->idFromPost();
        $existing = $id ? $this->projects->find($id) : null;
        if ($id && $existing === null) {
            $this->redirect('projects');
        }

        $data = [
            'titre'          => $this->postString('titre'),
            'titre_en'       => $this->postOptional('titre_en'),
            'description'    => $this->postString('description'),
            'description_en' => $this->postOptional('description_en'),
            'date'           => $this->postString('date'),
            'image'          => $existing['image'] ?? '',
            'badge'          => $this->postOptional('badge'),
            'badge_en'       => $this->postOptional('badge_en'),
            'lien_demo'      => $this->postOptional('lien_demo'),
            'lien_code'      => $this->postOptional('lien_code'),
            'ordre'          => $this->postOrder(),
        ];
        $technologyIds = $this->idsFromPost('technologies');

        // Validation côté serveur (le "required" du HTML ne suffit jamais)
        $errors = [];
        if ($data['titre'] === '' || mb_strlen($data['titre']) > 255) {
            $errors[] = 'Le titre est obligatoire (255 caractères maximum).';
        }
        if ($data['description'] === '') {
            $errors[] = 'La description est obligatoire.';
        }
        if ($data['date'] !== '' && !self::isValidDate($data['date'])) {
            $errors[] = "La date n'est pas valide.";
        }
        if ($data['date'] === '') {
            $data['date'] = null;
        }
        if (($data['titre_en'] !== null) && mb_strlen($data['titre_en']) > 255) {
            $errors[] = 'Le titre anglais doit faire 255 caractères maximum.';
        }
        if (($data['badge'] !== null && mb_strlen($data['badge']) > 60) || ($data['badge_en'] !== null && mb_strlen($data['badge_en']) > 60)) {
            $errors[] = 'Le badge doit faire 60 caractères maximum.';
        }
        if (!self::isValidUrl($data['lien_demo'])) {
            $errors[] = 'Le lien de démo doit être une adresse complète (https://…).';
        }
        if (!self::isValidUrl($data['lien_code'])) {
            $errors[] = 'Le lien du code doit être une adresse complète (https://…).';
        }
        if ($data['ordre'] === null) {
            $errors[] = "L'ordre doit être un nombre entre 0 et 999.";
            $data['ordre'] = $this->postString('ordre'); // réaffiché tel quel dans le formulaire
        }

        // Nouvelle image envoyée ?
        $newImage = null;
        if (!$errors && !empty($_FILES['image']['name'])) {
            $uploader = new FileUploader('image');
            $newImage = $uploader->save();
            if ($newImage === null) {
                $errors[] = "Image : " . $uploader->getError();
            }
        }

        if ($errors) {
            $formData = ['id' => $id ?: null, 'technologies' => array_map(fn($t) => ['id' => $t], $technologyIds)] + $data;
            return $this->form($formData, $errors);
        }

        if ($newImage !== null) {
            FileUploader::delete($existing['image'] ?? null); // l'ancienne image ne sert plus
            $data['image'] = $newImage;
        }

        if ($id) {
            $this->projects->update($id, $data, $technologyIds);
            $this->redirect('projects', 'Projet modifié.');
        }
        $this->projects->insert($data, $technologyIds);
        $this->redirect('projects', 'Projet ajouté.');
    }

    // "2026-13-45" serait accepté par createFromFormat (converti en 2027-02-14) :
    // on vérifie que la date relue est identique à la saisie
    private static function isValidDate(string $date): bool
    {
        $parsed = \DateTime::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }

    private function delete(): never
    {
        $this->requirePost();
        $project = $this->projects->find($this->idFromPost());
        if ($project !== null) {
            FileUploader::delete($project['image']);
            $this->projects->delete((int) $project['id']);
        }
        $this->redirect('projects', 'Projet supprimé.');
    }
}
