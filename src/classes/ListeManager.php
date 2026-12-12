<?php

/**
 * Les listes perso d'un utilisateur :
 *   - "Ma liste" : les matchs à regarder (table a_regarder)
 *   - ses favoris (table favori)
 * Les deux tables ont la même structure, mais elles restent séparées :
 * un match peut être dans ma liste sans être un favori, et inversement.
 */
class ListeManager {
    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    // ---------- Ma liste (à regarder) ----------

    public function estDansMaListe(int $idUtilisateur, int $idMatch): bool {
        $stmt = $this->pdo->prepare("
            SELECT id FROM a_regarder
            WHERE id_utilisateur = :id_utilisateur AND id_match = :id_match
        ");
        $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_match'       => $idMatch,
        ]);

        if ($stmt->fetch()) {
            return true;
        }
        return false;
    }

    /**
     * Ajoute le match à ma liste s'il n'y est pas, l'enlève s'il y est déjà.
     */
    public function basculerMaListe(int $idUtilisateur, int $idMatch): void {
        if ($this->estDansMaListe($idUtilisateur, $idMatch)) {
            $stmt = $this->pdo->prepare("
                DELETE FROM a_regarder
                WHERE id_utilisateur = :id_utilisateur AND id_match = :id_match
            ");
        } else {
            $stmt = $this->pdo->prepare("
                INSERT INTO a_regarder (id_utilisateur, id_match)
                VALUES (:id_utilisateur, :id_match)
            ");
        }
        $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_match'       => $idMatch,
        ]);
    }

    // ---------- Favoris ----------

    public function estFavori(int $idUtilisateur, int $idMatch): bool {
        $stmt = $this->pdo->prepare("
            SELECT id FROM favori
            WHERE id_utilisateur = :id_utilisateur AND id_match = :id_match
        ");
        $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_match'       => $idMatch,
        ]);

        if ($stmt->fetch()) {
            return true;
        }
        return false;
    }

    /**
     * Met le match en favori s'il ne l'est pas, l'enlève des favoris sinon.
     */
    public function basculerFavori(int $idUtilisateur, int $idMatch): void {
        if ($this->estFavori($idUtilisateur, $idMatch)) {
            $stmt = $this->pdo->prepare("
                DELETE FROM favori
                WHERE id_utilisateur = :id_utilisateur AND id_match = :id_match
            ");
        } else {
            $stmt = $this->pdo->prepare("
                INSERT INTO favori (id_utilisateur, id_match)
                VALUES (:id_utilisateur, :id_match)
            ");
        }
        $stmt->execute([
            'id_utilisateur' => $idUtilisateur,
            'id_match'       => $idMatch,
        ]);
    }
}
