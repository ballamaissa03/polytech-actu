<?php
// index.php
// Front controller : point d'entrée unique de l'application.
// Charge les briques MVC puis délègue au contrôleur adapté.

require __DIR__ . '/config/database.php';
require __DIR__ . '/models/Article.php';
require __DIR__ . '/models/Categorie.php';
require __DIR__ . '/controllers/NewsController.php';

$db = Database::getConnection();

// Routage très simple : ?action=xxx choisit le contrôleur/action à exécuter.
// Par défaut : NewsController::index()
$action = $_GET['action'] ?? 'index';

$controller = new NewsController($db);

switch ($action) {
    case 'index':
    default:
        $controller->index();
        break;
}
