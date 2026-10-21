<?php

require_once 'view/SBAdminTemplate.php';

class ProjectViewer {
    public function showList($projects) {
    $html = "<h1 class='h3 mb-4 text-gray-800'>Liste des projets</h1>";
    $html .= "<a href='?action=create' class='btn btn-primary mb-3'>Ajouter</a>";
    $html .= "<div class='table-responsive'><table class='table table-bordered'><thead><tr>
                <th>Titre</th>
                <th>Description</th>
                <th>Date</th>
                <th>Technologies</th>
                <th>Image</th>
                <th>Actions</th>
              </tr></thead><tbody>";

    foreach ($projects as $p) {
        $techs = implode(', ', array_map(fn($t) => htmlspecialchars($t['nom']), $p['technologies']));
        $html .= "<tr>
            <td>" . htmlspecialchars($p['titre']) . "</td>
            <td>" . htmlspecialchars($p['description']) . "</td>
            <td>" . htmlspecialchars($p['date']) . "</td>
            <td>$techs</td>
            <td>";

      if (!empty($p['image'])) {
                // Chemin relatif vers le dossier d'upload
                $imagePath = 'uploads/' . $p['image'];
                
                if (file_exists($imagePath)) {
                    $html .= "<img src='$imagePath' alt='img' width='100'>";
                } else {
                    $html .= "<span class='text-danger'>Image manquante</span>";
                }
            } else {
                $html .= "<span class='text-muted'>Aucune image</span>";
            }

        $html .= "</td>
            <td>
                <a href='?action=edit&id={$p['id']}' class='btn btn-warning btn-sm'>Modifier</a>
                " . SBAdminTemplate::deleteButton('projects', (int) $p['id']) . "
            </td>
        </tr>";
    }

    $html .= "</tbody></table></div>";
    return (new SBAdminTemplate())->printPage($html);
}


    public function showForm($project = null, $allTechs = []) {
        $isEdit = $project !== null;
        $titre = $isEdit ? htmlspecialchars($project['titre']) : '';
        $description = $isEdit ? htmlspecialchars($project['description']) : '';
        $date = $isEdit ? htmlspecialchars($project['date']) : '';
        $selectedTechs = $isEdit ? array_column($project['technologies'], 'id') : [];

        $html = "<h1 class='h3 mb-4 text-gray-800'>" . ($isEdit ? "Modifier" : "Ajouter") . " un projet</h1>";
        $html .= "<form method='POST' enctype='multipart/form-data'>" . Csrf::field() . "
            <div class='form-group'>
                <label>Titre</label>
                <input type='text' name='titre' class='form-control' value='$titre'>
            </div>
            <div class='form-group'>
                <label>Description</label>
                <textarea name='description' class='form-control'>$description</textarea>
            </div>
            <div class='form-group'>
                <label>Date</label>
                <input type='date' name='date' class='form-control' value='$date'>
            </div>
            <div class='form-group'>
            <label>Image (fichier)</label>
            <input type='file' name='image' class='form-control-file' accept='image/jpeg,image/png,image/gif,image/webp'>
            <small class='form-text text-muted'>JPG, PNG, GIF ou WebP — 2 Mo maximum</small>
            </div>
            <div class='form-group'>
                <label>Technologies</label><br>";

        foreach ($allTechs as $tech) {
            $checked = in_array($tech['id'], $selectedTechs) ? 'checked' : '';
            $html .= "<div class='form-check form-check-inline'>
                        <input class='form-check-input' type='checkbox' name='technologies[]' value='" . (int) $tech['id'] . "' $checked>
                        <label class='form-check-label'>" . htmlspecialchars($tech['nom']) . "</label>
                      </div>";
        }

        $html .= "</div><button type='submit' class='btn btn-success'>" . ($isEdit ? "Modifier" : "Ajouter") . "</button>
        </form>";

        return (new SBAdminTemplate())->printPage($html);
    }
}
