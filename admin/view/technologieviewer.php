

<?php

//View (HTML + design)

require_once 'view/SBAdminTemplate.php';

class TechnologieViewer {
    public function showList(array $technologies): string {
        $html = "<h1 class='h3 mb-4 text-gray-800'>Technologies</h1>";
        $html .= "<a href='?section=technologies&action=create' class='btn btn-primary mb-3'>Ajouter</a>";
        $html .= "<div class='table-responsive'><table class='table table-bordered'><thead><tr>
                    <th>Nom</th><th>Actions</th>
                  </tr></thead><tbody>";

        foreach ($technologies as $t) {
            $html .= "<tr>
                        <td>" . htmlspecialchars($t['nom']) . "</td>
                        <td>
                            <a href='?section=technologies&action=edit&id={$t['id']}' class='btn btn-warning btn-sm'>Modifier</a>
                            <a href='?section=technologies&action=delete&id={$t['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Supprimer ?\")'>Supprimer</a>
                        </td>
                      </tr>";
        }

        $html .= "</tbody></table></div>";

        return (new SBAdminTemplate())->printPage($html);
    }

    public function showForm(?array $technologie = null): string {
        $isEdit = $technologie !== null;
        $nom = $isEdit ? htmlspecialchars($technologie['nom']) : '';

        $html = "<h1 class='h3 mb-4 text-gray-800'>" . ($isEdit ? "Modifier" : "Ajouter") . " une technologie</h1>";
        $html .= "<form method='POST'>
            <div class='form-group'>
                <label>Nom</label>
                <input type='text' name='nom' class='form-control' value='$nom'>
            </div>
            <button type='submit' class='btn btn-success'>" . ($isEdit ? "Modifier" : "Ajouter") . "</button>
        </form>";

        return (new SBAdminTemplate())->printPage($html);
    }
}
