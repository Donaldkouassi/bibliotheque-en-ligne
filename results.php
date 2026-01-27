<?php
require_once 'db.php';

// 1. Récupération du terme de recherche
$query = isset($_GET['query']) ? trim($_GET['query']) : '';
$results = [];

// 2. Exécution de la recherche si le champ n'est pas vide
if (!empty($query)) {
    $results = searchBooks($query);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche | D-CLIC Library</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container header-content">
            <div class="logo">
                <a href="index.php">
                    <i class="fas fa-book-reader"></i> <span>D-CLIC Library</span>
                </a>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="wishlist.php">Ma Liste</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container page-results">
        <section class="search-info" style="margin-top: 20px;">
            <?php if (!empty($query)): ?>
                <h2><i class="fas fa-search"></i> Résultats pour : <span class="query-text" style="color: var(--secondary);">"<?= htmlspecialchars($query) ?>"</span></h2>
                <p class="results-count"><strong><?= count($results) ?></strong> livre(s) trouvé(s)</p>
            <?php else: ?>
                <h2>Veuillez saisir un titre ou un auteur dans la barre de recherche</h2>
                <a href="index.php" class="btn-back" style="text-decoration:none;"><i class="fas fa-arrow-left"></i> Retour à l'accueil</a>
            <?php endif; ?>
        </section>

        <div class="books-grid" style="margin-top: 30px;">
            <?php if (!empty($results)): ?>
                <?php foreach ($results as $l): 
                    // --- MODIFICATION : SÉCURISATION DE LA COVER ---
                    $image_bdd = $l['image_url']; 

                    // Vérification physique du fichier sur le serveur
                    if (!empty($image_bdd) && file_exists($image_bdd)) {
                        $image_display = $image_bdd;
                    } else {
                        // Image de secours si le fichier est introuvable
                        $image_display = 'uploads/default_cover.jpg';
                    }
                ?>
                    <article class="book-card">
                        <div class="book-img">
                            <img src="<?= $image_display ?>" alt="Couverture de <?= htmlspecialchars($l['titre']) ?>">
                            <div class="overlay">
                                <a href="details.php?id=<?= $l['id'] ?>" class="btn-view">Consulter</a>
                            </div>
                        </div>
                        <div class="book-info">
                            <span class="edition-tag"><?= htmlspecialchars($l['maison_edition'] ?: 'Édition Standard') ?></span>
                            <h4><?= htmlspecialchars($l['titre']) ?></h4>
                            <p class="author">par <strong><?= htmlspecialchars($l['auteur']) ?></strong></p>
                        </div>
                    </article>
                <?php endforeach; ?>

            <?php elseif (!empty($query)): ?>
                <div class="no-results" style="text-align: center; padding: 50px 0;">
                    <i class="fas fa-search-minus fa-4x" style="color: #ccc; margin-bottom: 20px;"></i>
                    <h3>Désolé, aucun livre ne correspond à votre recherche.</h3>
                    <p>Vérifiez l'orthographe ou essayez un autre mot-clé.</p>
                    <a href="index.php" class="btn-primary" style="display:inline-block; margin-top:20px; text-decoration:none;">Retour à la boutique</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Bibliothèque D-CLIC - Système de recherche</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>