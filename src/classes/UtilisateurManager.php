<?php

/**
 * Toutes les requêtes SQL qui concernent les utilisateurs.
 */
class UtilisateurManager {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    /**
     * Cherche un utilisateur par son e-mail, avec le nom de son rôle.
     * Renvoie null si l'e-mail n'existe pas.
     */
    public function getByEmail(string $email): ?array {
        $stmt = $this->pdo->prepare("
            SELECT u.id, u.username, u.email, u.mot_de_passe_hash, r.nom AS role
            FROM utilisateur u
            JOIN role r ON u.id_role = r.id
            WHERE u.email = :email
        ");
        $stmt->execute(['email' => $email]);
        $utilisateur = $stmt->fetch();

        if (!$utilisateur) {
            return null;
        }
        return $utilisateur;
    }

    /**
     * Vrai si le nom d'utilisateur OU l'e-mail est déjà pris.
     */
    public function existe(string $username, string $email): bool {
        $stmt = $this->pdo->prepare("
            SELECT id FROM utilisateur
            WHERE username = :username OR email = :email
        ");
        $stmt->execute([
            'username' => $username,
            'email'    => $email,
        ]);

        if ($stmt->fetch()) {
            return true;
        }
        return false;
    }

    /**
     * Crée un compte avec le rôle "utilisateur".
     * On reçoit le mot de passe déjà haché.
     */
    public function create(string $username, string $email, string $motDePasseHash): void {
        $stmt = $this->pdo->prepare("
            INSERT INTO utilisateur (username, email, mot_de_passe_hash, id_role)
            VALUES (:username, :email, :hash, (SELECT id FROM role WHERE nom = 'utilisateur'))
        ");
        $stmt->execute([
            'username' => $username,
            'email'    => $email,
            'hash'     => $motDePasseHash,
        ]);
    }
    /**
     * Cherche un utilisateur par son id (sans le mot de passe).
     * Renvoie null s'il n'existe pas.
     */
    public function getById(int $id): ?array {
        $stmt = $this->pdo->prepare("
            SELECT id, username, bio
            FROM utilisateur
            WHERE id = :id
        ");
        $stmt->execute(['id' => $id]);
        $utilisateur = $stmt->fetch();

        if (!$utilisateur) {
            return null;
        }
        return $utilisateur;
    }
}
