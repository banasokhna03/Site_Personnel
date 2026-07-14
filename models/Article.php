<?php
/**
 * Modèle Article
 * Gère l'accès aux données de la table Article
 */
class Article
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Récupère tous les articles (avec le libellé de leur catégorie)
     * triés du plus récent au plus ancien
     */
    public function getAll()
    {
        $stmt = $this->pdo->query("
            SELECT a.*, c.libelle as categorie_libelle 
            FROM Article a 
            JOIN Categorie c ON a.categorie = c.id 
            ORDER BY a.dateCreation DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les articles d'une catégorie donnée
     */
    public function getByCategorie($categorieId)
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, c.libelle as categorie_libelle 
            FROM Article a 
            JOIN Categorie c ON a.categorie = c.id 
            WHERE a.categorie = ? 
            ORDER BY a.dateCreation DESC
        ");
        $stmt->execute([$categorieId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un article par son id
     */
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, c.libelle as categorie_libelle 
            FROM Article a 
            JOIN Categorie c ON a.categorie = c.id 
            WHERE a.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crée un nouvel article
     */
    public function create($titre, $contenu, $categorie)
    {
        $stmt = $this->pdo->prepare("INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)");
        return $stmt->execute([$titre, $contenu, $categorie]);
    }
}
