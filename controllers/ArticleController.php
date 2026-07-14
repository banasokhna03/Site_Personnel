<?php
require_once __DIR__ . '/../models/Article.php';
require_once __DIR__ . '/../models/Categorie.php';

/**
 * Contrôleur ArticleController
 * Gère les pages publiques : accueil (liste) et détail d'un article
 */
class ArticleController
{
    private $articleModel;
    private $categorieModel;

    public function __construct($pdo)
    {
        $this->articleModel = new Article($pdo);
        $this->categorieModel = new Categorie($pdo);
    }

    /**
     * Page d'accueil : liste des articles (toutes catégories ou une catégorie précise)
     */
    public function index()
    {
        $categorie_id = isset($_GET['categorie']) ? (int)$_GET['categorie'] : null;
        $categorie_nom = 'Toutes les actualités';

        if ($categorie_id) {
            $cat = $this->categorieModel->getById($categorie_id);
            if ($cat) {
                $categorie_nom = $cat['libelle'];
            }
            $articles = $this->articleModel->getByCategorie($categorie_id);
        } else {
            $articles = $this->articleModel->getAll();
        }

        // Données nécessaires à la navigation (menu des catégories)
        $categories = $this->categorieModel->getAll();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/articles/index.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Page de détail d'un article
     */
    public function show()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $article = $id > 0 ? $this->articleModel->getById($id) : null;

        // Données nécessaires à la navigation (menu des catégories)
        $categories = $this->categorieModel->getAll();

        require __DIR__ . '/../views/layouts/header.php';

        if (!$article) {
            echo '<div class="error-message"><p>Article non trouvé.</p></div>';
            require __DIR__ . '/../views/layouts/footer.php';
            exit;
        }

        require __DIR__ . '/../views/articles/show.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }
}
