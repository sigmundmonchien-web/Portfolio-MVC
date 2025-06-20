<?php

class FileUploader {
    private const MAX_SIZE = 2 * 1024 * 1024;
    private const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'gif'];
    private string $error = '';
    private string $fieldName;

    public function __construct(string $fieldName) {
        $this->fieldName = $fieldName;
    }

    public function getError(): string {
        return $this->error;
    }

    public function isValid(): bool {
        if (!isset($_FILES[$this->fieldName])) {
            $this->error = "Aucun fichier reçu";
            return false;
        }
        
        $file = $_FILES[$this->fieldName];
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->error = match($file['error']) {
                UPLOAD_ERR_INI_SIZE => "Fichier trop volumineux (limite serveur)",
                UPLOAD_ERR_FORM_SIZE => "Fichier trop volumineux (limite formulaire)",
                UPLOAD_ERR_PARTIAL => "Téléchargement partiel",
                UPLOAD_ERR_NO_FILE => "Aucun fichier téléchargé",
                UPLOAD_ERR_NO_TMP_DIR => "Dossier temporaire manquant",
                UPLOAD_ERR_CANT_WRITE => "Erreur d'écriture disque",
                UPLOAD_ERR_EXTENSION => "Extension bloquée",
                default => "Erreur inconnue (code: {$file['error']})"
            };
            return false;
        }
        
        return $this->validateSize($file) && $this->validateExtension($file);
    }

    private function validateSize(array $file): bool {
        if ($file['size'] > self::MAX_SIZE) {
            $this->error = "Taille max dépassée (". round(self::MAX_SIZE/1024). " Ko max)";
            return false;
        }
        return true;
    }

    private function validateExtension(array $file): bool {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, self::ALLOWED_EXT)) {
            $this->error = "Format invalide. Formats acceptés: " . implode(', ', self::ALLOWED_EXT);
            return false;
        }
        return true;
    }

    public function save(string $targetDir = '.'): ?string {
        if (!$this->isValid()) {
            return null;
        }

        $file = $_FILES[$this->fieldName];
        
        if (!is_dir($targetDir) && !mkdir($targetDir, 0777, true) && !is_dir($targetDir)) {
            $this->error = "Impossible de créer le dossier: $targetDir";
            return null;
        }

        $newName = uniqid() . '_' . $file['name'];
        $fullPath = rtrim($targetDir, '/') . '/' . $newName;

        return move_uploaded_file($file['tmp_name'], $fullPath)
            ? $newName
            : null;
    }
}