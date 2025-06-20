<?php

require_once 'view/SBAdminTemplate.php';

class CompetenceViewer {
    public function showList(array $competences): string {
        $html = "<h1 class='h3 mb-4 text-gray-800'>Compétences</h1>";
        $html .= "<a href='?section=competences&action=create' class='btn btn-primary mb-3'>Ajouter</a>";
        $html .= "<div class='table-responsive'><table class='table table-bordered'><thead><tr>
                    <th>Nom</th><th>Technologies</th><th>Actions</th>
                  </tr></thead><tbody>";

        foreach ($competences as $c) {
            $techs = implode(', ', array_map(fn($t) => htmlspecialchars($t['nom']), $c['technologies']));
            $html .= "<tr>
                        <td>" . htmlspecialchars($c['nom']) . "</td>
                        <td>$techs</td>
                        <td>
                            <a href='?section=competences&action=edit&id={$c['id']}' class='btn btn-warning btn-sm'>Modifier</a>
                            <a href='?section=competences&action=delete&id={$c['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Supprimer ?\")'>Supprimer</a>
                        </td>
                      </tr>";
        }

        $html .= "</tbody></table></div>";

        return (new SBAdminTemplate())->printPage($html);
    }

    public function showForm(?array $competence = null, array $allTechs = []): string {
        $isEdit = $competence !== null;
        $nom = $isEdit ? htmlspecialchars($competence['nom']) : '';
        $selectedTechs = $isEdit ? array_column($competence['technologies'], 'id') : [];

        $html = "<h1 class='h3 mb-4 text-gray-800'>" . ($isEdit ? "Modifier" : "Ajouter") . " une compétence</h1>";
        $html .= "<form method='POST'>
            <div class='form-group'>
                <label>Nom</label>
                <input type='text' name='nom' class='form-control' value='$nom'>
            </div>
            <div class='form-group'>
                <label>Technologies</label><br>";

        foreach ($allTechs as $tech) {
            $checked = in_array($tech['id'], $selectedTechs) ? 'checked' : '';
            $html .= "<div class='form-check form-check-inline'>
                        <input class='form-check-input' type='checkbox' name='technologies[]' value='{$tech['id']}' $checked>
                        <label class='form-check-label'>{$tech['nom']}</label>
                      </div>";
        }

        $html .= "</div><button type='submit' class='btn btn-success'>" . ($isEdit ? "Modifier" : "Ajouter") . "</button>
        </form>";

        return (new SBAdminTemplate())->printPage($html);
    }
}
