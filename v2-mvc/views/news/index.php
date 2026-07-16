<?php
// views/news/index.php
// Vue : se contente d'afficher les données préparées par le contrôleur.
// Aucune requête SQL ici — uniquement du HTML + variables déjà prêtes.

require __DIR__ . '/../layout/header.php';
?>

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

<?php require __DIR__ . '/../layout/footer.php'; ?>
