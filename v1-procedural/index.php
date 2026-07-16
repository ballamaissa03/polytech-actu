<?php
require 'config.php';

// Récupération de la catégorie sélectionnée (Accueil = pas de filtre)
$catId = isset($_GET['cat']) ? (int) $_GET['cat'] : 0;

// Récupération de la liste des catégories pour construire le menu
$stmtCat = $pdo->query("SELECT id, libelle FROM Categorie ORDER BY id");
$categories = $stmtCat->fetchAll();

// Construction de la requête des articles (avec ou sans filtre)
if ($catId > 0) {
    $stmt = $pdo->prepare(
        "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         WHERE a.categorie = :cat
         ORDER BY a.dateCreation DESC"
    );
    $stmt->execute([':cat' => $catId]);
} else {
    $stmt = $pdo->query(
        "SELECT a.id, a.titre, a.contenu, a.dateCreation, c.libelle AS categorie
         FROM Article a
         JOIN Categorie c ON a.categorie = c.id
         ORDER BY a.dateCreation DESC"
    );
}
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Polytech Actu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header class="site-header">
        <h1>ACTUALITÉS POLYTECHNICIENNES</h1>
    </header>

    <nav class="main-nav">
        <a href="index.php" class="<?= $catId === 0 ? 'active' : '' ?>">Accueil</a>
        <?php foreach ($categories as $cat): ?>
            <a href="index.php?cat=<?= $cat['id'] ?>"
               class="<?= $catId === (int)$cat['id'] ? 'active' : '' ?>">
                <?= htmlspecialchars($cat['libelle']) ?>
            </a>
        <?php endforeach; ?>
    </nav>

    <main class="content">
        <h2 class="page-title">Les dernières actualités</h2>

        <?php if (empty($articles)): ?>
            <p class="empty">Aucune actualité pour le moment.</p>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
                <article class="news-card">
                    <h3><?= htmlspecialchars($article['titre']) ?></h3>
                    <p>
                        <?php
                            $extrait = mb_substr($article['contenu'], 0, 220);
                            echo htmlspecialchars($extrait) . '...';
                        ?>
                    </p>
                    <div class="meta">
                        <span class="badge"><?= htmlspecialchars($article['categorie']) ?></span>
                        <span class="date"><?= date('d/m/Y', strtotime($article['dateCreation'])) ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

</body>
</html>
