<?php

class FileUploader {
    private const MAX_SIZE = 2 * 1024 * 1024; 
    private const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'gif'];
    private string $error = '';

    public function getError(): string {
        return $this->error;
    }

    public function validateSize(array $file): bool {
        if ($file['size'] > self::MAX_SIZE) {
            $this->error = "Le fichier dépasse la taille autorisée (" . self::MAX_SIZE/1024 . " Ko).";
            return false;
        }
        return true;
    }

    public function validateExtension(array $file): bool {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXT)) {
            $this->error = "Extension non autorisée. Formats valides : " . implode(', ', self::ALLOWED_EXT);
            return false;
        }
        return true;
    }

    public function saveFile(array $file, string $targetDir): ?string {
        if (!isset($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
            $this->error = "Aucun fichier valide reçu.";
            return null;
        }

        if (!$this->validateSize($file) || !$this->validateExtension($file)) {
            return null;
        }

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $newName = uniqid() . '.' . $ext;
        $fullPath = rtrim($targetDir, '/') . '/' . $newName;

        if (move_uploaded_file($file['tmp_name'], $fullPath)) {
            return $fullPath;
        } else {
            $this->error = "Erreur pendant la sauvegarde du fichier.";
            return null;
        }
    }
}
