<?php
// models/Article.php
// Modèle : responsable UNIQUEMENT de l'accès aux données de la table Article

class Article
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /**
     * Récupère les articles, éventuellement filtrés par catégorie.
     * @param int $categorieId 0 = pas de filtre (toutes les catégories)
     */
    public function getAll(int $categorieId = 0): array
    {
        if ($categorieId > 0) {
            $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
                    FROM Article a
                    JOIN Categorie c ON a.categorie = c.id
                    WHERE a.categorie = :cat
                    ORDER BY a.dateCreation DESC";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':cat' => $categorieId]);
        } else {
            $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
                    FROM Article a
                    JOIN Categorie c ON a.categorie = c.id
                    ORDER BY a.dateCreation DESC";
            $stmt = $this->db->query($sql);
        }

        return $stmt->fetchAll();
    }

    /**
     * Récupère un seul article par son id.
     */
    public function getById(int $id): ?array
    {
        $sql = "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
                FROM Article a
                JOIN Categorie c ON a.categorie = c.id
                WHERE a.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();

        return $result ?: null;
    }
}
