<?php
require_once __DIR__ . '/../models/Article.php';
require_once __DIR__ . '/../models/Categorie.php';

/**
 * Contrôleur AdminController
 * Gère les pages d'administration : liste des articles, ajout d'un article
 */
class AdminController
{
    private $articleModel;
    private $categorieModel;

    public function __construct($pdo)
    {
        $this->articleModel = new Article($pdo);
        $this->categorieModel = new Categorie($pdo);
    }

    /**
     * Page d'administration : liste des articles
     */
    public function index()
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            // Pour le développement, on crée une session automatique
            $_SESSION['user'] = 'admin';
        }

        $articles = $this->articleModel->getAll();

        require __DIR__ . '/../views/admin/index.php';
    }

    /**
     * Page d'ajout d'un article (formulaire + traitement du POST)
     */
    public function ajouter()
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = $_POST['titre'] ?? '';
            $contenu = $_POST['contenu'] ?? '';
            $categorie = $_POST['categorie'] ?? '';

            if ($titre && $contenu && $categorie) {
                try {
                    $this->articleModel->create($titre, $contenu, $categorie);
                    $message = '<div class="success-message">✅ Article ajouté avec succès !</div>';
                } catch (PDOException $e) {
                    $message = '<div class="error-message">❌ Erreur lors de l\'ajout : ' . $e->getMessage() . '</div>';
                }
            } else {
                $message = '<div class="error-message">❌ Tous les champs sont obligatoires.</div>';
            }
        }

        $categories = $this->categorieModel->getAll();

        require __DIR__ . '/../views/admin/ajouter.php';
    }
}
