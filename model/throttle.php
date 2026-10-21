<?php
/*
 * Limite le nombre de tentatives d'une action par adresse IP sur une période.
 * Utilisé pour le login (contre les essais de mots de passe en boucle)
 * et pour le formulaire de contact (contre le spam).
 *
 *   $throttle = new Throttle($pdo, 'login', 5, 15 * 60); // 5 essais par 15 min
 *   if ($throttle->isBlocked()) { ... }
 *   $throttle->hit();    // enregistre une tentative (ex. mauvais mot de passe)
 *   $throttle->clear();  // remet à zéro (ex. connexion réussie)
 *
 * Nécessite la table "throttle" (voir divers/portfolio.sql).
 */

class Throttle
{
    private string $ip;

    public function __construct(
        private PDO $pdo,
        private string $action,
        private int $maxAttempts,
        private int $periodSeconds
    ) {
        $this->ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
    }

    public function isBlocked(): bool
    {
        // Nettoyage des vieilles entrées au passage
        $this->pdo->prepare("DELETE FROM throttle WHERE created_at < ?")
            ->execute([date('Y-m-d H:i:s', time() - 86400)]);

        return $this->count() >= $this->maxAttempts;
    }

    public function hit(): void
    {
        $this->pdo->prepare("INSERT INTO throttle (ip, action, created_at) VALUES (?, ?, ?)")
            ->execute([$this->ip, $this->action, date('Y-m-d H:i:s')]);
    }

    public function clear(): void
    {
        $this->pdo->prepare("DELETE FROM throttle WHERE ip = ? AND action = ?")
            ->execute([$this->ip, $this->action]);
    }

    // Minutes restantes avant de pouvoir réessayer (pour le message d'erreur)
    public function minutesLeft(): int
    {
        $stmt = $this->pdo->prepare("SELECT MIN(created_at) FROM throttle WHERE ip = ? AND action = ? AND created_at >= ?");
        $stmt->execute([$this->ip, $this->action, $this->since()]);
        $oldest = $stmt->fetchColumn();
        if (!$oldest) {
            return 0;
        }
        return max(1, (int) ceil((strtotime($oldest) + $this->periodSeconds - time()) / 60));
    }

    private function count(): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM throttle WHERE ip = ? AND action = ? AND created_at >= ?");
        $stmt->execute([$this->ip, $this->action, $this->since()]);
        return (int) $stmt->fetchColumn();
    }

    private function since(): string
    {
        return date('Y-m-d H:i:s', time() - $this->periodSeconds);
    }
}
