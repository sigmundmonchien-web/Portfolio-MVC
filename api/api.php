
<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
header('Access-Control-Allow-Origin: *');

require_once '../model/pdo.php';
require_once '../model/projectmanager.php';
require_once '../model/competencemanager.php';
require_once '../model/technologiemanager.php';
require_once '../model/messagemanager.php';

$pdo = getPDO();

switch ($_SERVER['REQUEST_METHOD']) {
  case 'GET':
    if (isset($_GET['what'])) {
      switch ($_GET['what']) {
        case 'p':
          $pm = new ProjectManager($pdo);
          if (isset($_GET['id'])) {
            echo json_encode($pm->findOne((int)$_GET['id']));
          } elseif (isset($_GET['techno'])) {
            echo json_encode($pm->findAllByTechno($_GET['techno']));
          } else {
            echo json_encode($pm->findAll());
          }
          break;

        case 'c':
          $cm = new CompetenceManager($pdo);
          echo json_encode($cm->findAll());
          break;

        case 't':
          $tm = new TechnologieManager($pdo);
          echo json_encode($tm->findAll());
          break;

        default:
          echo json_encode(['success' => false, 'message' => 'Paramètre "what" invalide']);
      }
    } else {
      echo json_encode(['success' => false, 'message' => 'Paramètre "what" manquant']);
    }
    break;

 
case 'POST':
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);

    if (!$data && !empty($_POST)) {
        $data = $_POST; 
    }

    if ($data && isset($data['nom'], $data['email'], $data['message'])) {
        $mm = new MessageManager($pdo);

        $success = $mm->create($data['nom'], $data['email'], $data['message']);

        if ($success) {
            echo json_encode(['success' => true, 'message' => 'Message créé avec succès']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Échec de la création du message']);
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Données invalides']);
    }
    break;


  default:
    echo json_encode(['success' => false, 'message' => 'Méthode non supportée']);
}
