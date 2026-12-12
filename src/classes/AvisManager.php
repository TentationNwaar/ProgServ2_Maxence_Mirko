<?php

/**
 * Toutes les requêtes SQL qui concernent les avis.
 */
class AvisManager {
    // Tris possibles pour les avis d'un match (liste blanche, comme dans MatchManager)
    public const TRIS = [
        'recents'    => 'a.`date` DESC',
        'populaires' => 'nb_likes DESC, a.`date` DESC',
    ];

    private PDO $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    /**
     * Les avis d'un match, avec l'auteur et le nombre de likes.
     * $idUtilisateur : l'utilisateur connecté (0 pour un visiteur),
     * pour savoir s'il a déjà liké chaque avis (colonne deja_like : 1 ou 0).
     */
    public function getByMatch(int $idMatch, int $idUtilisateur = 0, string $tri = 'recents'): array {
        $ordre = self::TRIS[$tri] ?? self::TRIS['recents'];

        $stmt = $this->pdo->prepare("
            SELECT a.id, a.note, a.commentaire, a.`date`,
                   u.id AS id_utilisateur, u.username,
                   COUNT(l.id) AS nb_likes,
                   (SELECT COUNT(*) FROM like_avis
                    WHERE id_avis = a.id AND id_utilisateur = :moi) AS deja_like
            FROM avis a
            JOIN utilisateur u    ON a.id_utilisateur = u.id
            LEFT JOIN like_avis l ON l.id_avis        = a.id
            WHERE a.id_match = :id_match
            GROUP BY a.id
            ORDER BY $ordre
        ");
        $stmt->execute([
            'id_match' => $idMatch,
            'moi'      => $idUtilisateur,
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Ajoute un avis. La date est mise automatiquement par la base.
     */
    public function create(int $idUtilisateur, int $idMatch, int $note, ?string $commentaire): void {
        $stmt = $this->pdo->prepare("
            INSERT INTO avis (note, commentaire, id_utilisateur, id_match)
            VALUES (:note, :commentaire, :id_utilisateur, :id_match)
        ");
        $stmt->execute([
            'note'           => $note,
            'commentaire'    => $commentaire,
            'id_utilisateur' => $idUtilisateur,
            'id_match'       => $idMatch,
        ]);
    }

    /**
     * Combien d'avis pour chaque note : [5 => 12, 4 => 3, ..., 0 => 0].
     * Les notes que personne n'a données restent à 0.
     */
    public function getRepartition(int $idMatch): array {
        $stmt = $this->pdo->prepare("
            SELECT note, COUNT(*) AS nb
            FROM avis
            WHERE id_match = :id_match
            GROUP BY note
        ");
        $stmt->execute(['id_match' => $idMatch]);

        $repartition = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0, 0 => 0];
        foreach ($stmt->fetchAll() as $ligne) {
            $repartition[(int) $ligne['note']] = (int) $ligne['nb'];
        }
        return $repartition;
    }

    /**
     * Like un avis, ou retire le like s'il existe déjà.
     * On vérifie d'abord que l'avis appartient bien au match de la page.
     */
    public function basculerLike(int $idUtilisateur, int $idAvis, int $idMatch): void {
        $stmt = $this->pdo->prepare("SELECT id FROM avis WHERE id = :id_avis AND id_match = :id_match");
        $stmt->execute(['id_avis' => $idAvis, 'id_match' => $idMatch]);
        if (!$stmt->fetch()) {
            return; // avis inexistant ou d'un autre match : on ne fait rien
        }

        $params = [
            'id_utilisateur' => $idUtilisateur,
            'id_avis'        => $idAvis,
        ];

        $stmt = $this->pdo->prepare("
            SELECT id FROM like_avis
            WHERE id_utilisateur = :id_utilisateur AND id_avis = :id_avis
        ");
        $stmt->execute($params);

        if ($stmt->fetch()) {
            $stmt = $this->pdo->prepare("
                DELETE FROM like_avis
                WHERE id_utilisateur = :id_utilisateur AND id_avis = :id_avis
            ");
        } else {
            $stmt = $this->pdo->prepare("
                INSERT INTO like_avis (id_utilisateur, id_avis)
                VALUES (:id_utilisateur, :id_avis)
            ");
        }
        $stmt->execute($params);
    }
}
