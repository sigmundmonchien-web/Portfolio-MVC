<?php
declare(strict_types=1);

namespace App\Service;

use finfo;

/*
 * Upload d'images sécurisé :
 * - vérifie le VRAI type du fichier (son contenu), pas seulement l'extension :
 *   un "photo.jpg" qui contient du PHP est refusé
 * - vérifie que c'est une image lisible
 * - donne au fichier un nom aléatoire avec l'extension correspondant à son vrai type
 *   (le nom d'origine, choisi par l'utilisateur, n'est jamais réutilisé)
 */
final class FileUploader {
    private const MAX_SIZE = 2 * 1024 * 1024; // 2 Mo

    // Types autorisés => extension donnée au fichier enregistré
    private const ALLOWED_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    private string $error = '';
    private string $fieldName;

    public function __construct(string $fieldName) {
        $this->fieldName = $fieldName;
    }

    public function getError(): string {
        return $this->error;
    }

    public function isValid(): bool {
        if (!isset($_FILES[$this->fieldName]) || is_array($_FILES[$this->fieldName]['error'])) {
            $this->error = "Aucun fichier reçu";
            return false;
        }

        $file = $_FILES[$this->fieldName];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->error = match($file['error']) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "Fichier trop volumineux",
                UPLOAD_ERR_PARTIAL => "Téléchargement partiel, réessaie",
                UPLOAD_ERR_NO_FILE => "Aucun fichier téléchargé",
                default => "Erreur serveur pendant l'envoi (code {$file['error']})"
            };
            return false;
        }

        // Le fichier doit bien venir d'un envoi de formulaire
        if (!is_uploaded_file($file['tmp_name'])) {
            $this->error = "Fichier invalide";
            return false;
        }

        if ($file['size'] > self::MAX_SIZE) {
            $this->error = "Taille max dépassée (" . round(self::MAX_SIZE / 1024 / 1024) . " Mo)";
            return false;
        }

        if ($this->detectType($file['tmp_name']) === null) {
            $this->error = "Format invalide. Formats acceptés : JPG, PNG, GIF, WebP";
            return false;
        }

        return true;
    }

    // Type réel lu dans le contenu du fichier, ou null s'il n'est pas autorisé
    private function detectType(string $path): ?string {
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
        if (!isset(self::ALLOWED_TYPES[$mime])) {
            return null;
        }
        // Double contrôle : le fichier doit être une image réellement décodable
        if (@getimagesize($path) === false) {
            return null;
        }
        return $mime;
    }

    // Dossier des images envoyées (servi par le navigateur à l'adresse /uploads/)
    public const DIR = ROOT . '/public/uploads';

    // Supprime une image enregistrée (nom de fichier seul, jamais un chemin)
    public static function delete(?string $fileName): void {
        if ($fileName && basename($fileName) === $fileName && is_file(self::DIR . '/' . $fileName)) {
            unlink(self::DIR . '/' . $fileName);
        }
    }

    public function save(string $targetDir = self::DIR): ?string {
        if (!$this->isValid()) {
            return null;
        }

        $file = $_FILES[$this->fieldName];

        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            $this->error = "Impossible de créer le dossier d'upload";
            return null;
        }

        $extension = self::ALLOWED_TYPES[$this->detectType($file['tmp_name'])];
        $newName = bin2hex(random_bytes(16)) . '.' . $extension;
        $fullPath = rtrim($targetDir, '/') . '/' . $newName;

        if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
            $this->error = "Impossible d'enregistrer le fichier";
            return null;
        }
        return $newName;
    }
}
