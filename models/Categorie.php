<?php
/**
 * Modèle Categorie
 * Gère l'accès aux données de la table Categorie
 */
class Categorie
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère toutes les catégories triées par libellé
     */
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM Categorie ORDER BY libelle");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère une catégorie par son id
     */
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT libelle FROM Categorie WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
