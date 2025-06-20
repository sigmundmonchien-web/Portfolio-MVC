<?php

require_once 'view/SBAdminTemplate.php';

class MessageViewer {
    public function showList(array $messages): string {
        $html = "<h1 class='h3 mb-4 text-gray-800'>Messages reçus</h1>";
        $html .= "<div class='table-responsive'><table class='table table-bordered'><thead><tr>
                    <th>Nom</th><th>Email</th><th>Sujet</th><th>Message</th><th>Date</th><th>Actions</th>
                  </tr></thead><tbody>";

        foreach ($messages as $m) {
            $html .= "<tr>
                        <td>" . htmlspecialchars($m['nom']) . "</td>
                        <td><a href='mailto:" . htmlspecialchars($m['email']) . "'>" . htmlspecialchars($m['email']) . "</a></td>
                        <td>" . htmlspecialchars($m['sujet']) . "</td>
                        <td>" . nl2br(htmlspecialchars($m['message'])) . "</td>
                        <td>" . htmlspecialchars($m['date_envoi']) . "</td>
                        <td>
                                    <a href='?section=messages&action=show&id={$m['id']}' class='btn btn-info btn-sm'>Voir</a>
                            <a href='?section=messages&action=delete&id={$m['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Supprimer ce message ?\")'>Supprimer</a>
                        </td>
                      </tr>";
        }

        $html .= "</tbody></table></div>";
        return (new SBAdminTemplate())->printPage($html);
    }

    public function showMessage(array $msg): string {
    $html = "<h1 class='h3 mb-4 text-gray-800'>Message reçu</h1>";

    $html .= "<div class='card p-4'>";
    $html .= "<p><strong>Nom :</strong> " . htmlspecialchars($msg['nom']) . "</p>";
    $html .= "<p><strong>Email :</strong> " . htmlspecialchars($msg['email']) . "</p>";
    $html .= "<p><strong>Sujet :</strong> " . htmlspecialchars($msg['sujet']) . "</p>";
    $html .= "<p><strong>Message :</strong><br>" . nl2br(htmlspecialchars($msg['message'])) . "</p>";
    $html .= "</div>";

    $html .= "<a href='?section=messages&action=list' class='btn btn-secondary mt-3'>Retour</a>";

    return (new SBAdminTemplate())->printPage($html);
}

}
