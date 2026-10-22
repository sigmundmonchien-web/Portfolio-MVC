<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\TechnologyManager;

/*
 * Section "technologies" de l'admin.
 */
final class TechnologyController extends AdminController
{
    public function __construct(
        private TechnologyManager $technologies = new TechnologyManager(),
    ) {}

    public function handle(string $action): string
    {
        return match ($action) {
            'create' => $this->form(null),
            'edit'   => $this->edit(),
            'save'   => $this->save(),
            'delete' => $this->delete(),
            default  => $this->render('technologies/list', [
                'title'        => 'Technologies',
                'technologies' => $this->technologies->findAll(),
            ]),
        };
    }

    private function edit(): string
    {
        $technology = $this->technologies->find($this->idFromQuery());
        if ($technology === null) {
            $this->redirect('technologies');
        }
        return $this->form($technology);
    }

    private function form(?array $technology, array $errors = []): string
    {
        return $this->render('technologies/form', [
            'title'      => !empty($technology['id']) ? 'Modifier une technologie' : 'Ajouter une technologie',
            'technology' => $technology,
            'errors'     => $errors,
        ]);
    }

    private function save(): string
    {
        $this->requirePost();

        $id   = $this->idFromPost();
        $data = ['nom' => $this->postString('nom')];

        if ($data['nom'] === '' || mb_strlen($data['nom']) > 255) {
            return $this->form(['id' => $id ?: null] + $data, ['Le nom est obligatoire (255 caractères maximum).']);
        }

        if ($id) {
            $this->technologies->update($id, $data);
            $this->redirect('technologies', 'Technologie modifiée.');
        }
        $this->technologies->insert($data);
        $this->redirect('technologies', 'Technologie ajoutée.');
    }

    private function delete(): never
    {
        $this->requirePost();
        $this->technologies->delete($this->idFromPost());
        $this->redirect('technologies', 'Technologie supprimée.');
    }
}
