<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\CompetenceManager;
use App\Model\TechnologyManager;

/*
 * Section "competences" de l'admin (même schéma que les projets).
 */
final class CompetenceController extends AdminController
{
    public function __construct(
        private CompetenceManager $competences = new CompetenceManager(),
        private TechnologyManager $technologies = new TechnologyManager(),
    ) {}

    public function handle(string $action): string
    {
        return match ($action) {
            'create' => $this->form(null),
            'edit'   => $this->edit(),
            'save'   => $this->save(),
            'delete' => $this->delete(),
            default  => $this->render('competences/list', [
                'title'       => 'Compétences',
                'competences' => $this->competences->findAll(),
            ]),
        };
    }

    private function edit(): string
    {
        $competence = $this->competences->find($this->idFromQuery());
        if ($competence === null) {
            $this->redirect('competences');
        }
        return $this->form($competence);
    }

    private function form(?array $competence, array $errors = []): string
    {
        return $this->render('competences/form', [
            'title'        => !empty($competence['id']) ? 'Modifier une compétence' : 'Ajouter une compétence',
            'competence'   => $competence,
            'technologies' => $this->technologies->findAll(),
            'errors'       => $errors,
        ]);
    }

    private function save(): string
    {
        $this->requirePost();

        $id            = $this->idFromPost();
        $data = [
            'nom'            => $this->postString('nom'),
            'nom_en'         => $this->postOptional('nom_en'),
            'description'    => $this->postOptional('description'),
            'description_en' => $this->postOptional('description_en'),
            'ordre'          => $this->postOrder(),
        ];
        $technologyIds = $this->idsFromPost('technologies');

        $errors = [];
        if ($data['nom'] === '' || mb_strlen($data['nom']) > 255) {
            $errors[] = 'Le nom est obligatoire (255 caractères maximum).';
        }
        if ($data['nom_en'] !== null && mb_strlen($data['nom_en']) > 255) {
            $errors[] = 'Le nom anglais doit faire 255 caractères maximum.';
        }
        if (($data['description'] !== null && mb_strlen($data['description']) > 500) || ($data['description_en'] !== null && mb_strlen($data['description_en']) > 500)) {
            $errors[] = 'La description doit faire 500 caractères maximum.';
        }
        if ($data['ordre'] === null) {
            $errors[] = "L'ordre doit être un nombre entre 0 et 999.";
            $data['ordre'] = $this->postString('ordre');
        }
        if ($errors) {
            $formData = ['id' => $id ?: null, 'technologies' => array_map(fn($t) => ['id' => $t], $technologyIds)] + $data;
            return $this->form($formData, $errors);
        }

        if ($id) {
            $this->competences->update($id, $data, $technologyIds);
            $this->redirect('competences', 'Compétence modifiée.');
        }
        $this->competences->insert($data, $technologyIds);
        $this->redirect('competences', 'Compétence ajoutée.');
    }

    private function delete(): never
    {
        $this->requirePost();
        $this->competences->delete($this->idFromPost());
        $this->redirect('competences', 'Compétence supprimée.');
    }
}
