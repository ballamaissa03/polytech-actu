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
