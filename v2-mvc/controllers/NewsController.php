<?php
// controllers/NewsController.php
// Contrôleur : reçoit la requête, appelle les modèles, transmet les données à la vue

class NewsController
{
    private Article $articleModel;
    private Categorie $categorieModel;

    public function __construct(PDO $db)
    {
        $this->articleModel = new Article($db);
        $this->categorieModel = new Categorie($db);
    }

    /**
     * Action "index" : liste des actualités, filtrée ou non par catégorie
     */
    public function index(): void
    {
        $catId = isset($_GET['cat']) ? (int) $_GET['cat'] : 0;

        $articles = $this->articleModel->getAll($catId);
        $categories = $this->categorieModel->getAll();

        // Le contrôleur ne fait AUCUN affichage lui-même :
        // il transmet les données préparées à la vue.
        require __DIR__ . '/../views/news/index.php';
    }
}
