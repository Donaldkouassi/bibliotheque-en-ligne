<?php
require_once 'db.php';

$livres = getAllBooks(6);

try {
    $stmt = $pdo->query("SELECT COUNT(*) as total, SUM(nombre_exemplaire) as total_stock FROM livres");
    $stats = $stmt->fetch();
} catch (PDOException $e) {
    $stats = ['total' => 0, 'total_stock' => 0];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>D-CLIC Library | Accueil</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">
                        <i class="fas fa-book-reader"></i> <span>D-CLIC Library</span>
                    </a>
                </div>
                <nav>
                    <ul>
                        <li><a href="index.php" class="active">Accueil</a></li>
                        <li><a href="wishlist.php">Ma Liste</a></li>
                        <li><a href="admin.php" class="admin-link"><i class="fas fa-user-lock"></i> Admin</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container">
                <h2>Trouvez votre prochaine lecture</h2>
                <p>Explorez notre collection de <strong><?= (int)$stats['total'] ?></strong> livres uniques (<?= (int)$stats['total_stock'] ?> exemplaires disponibles).</p>
                
                <form action="results.php" method="GET" class="search-form">
                    <div class="search-group">
                        <i class="fas fa-search"></i>
                        <input type="text" name="query" placeholder="Titre, auteur ou mot-clé..." required>
                        <button type="submit">Rechercher</button>
                    </div>
                </form>
            </div>
        </section>

        <section class="container latest-section">
            <div class="section-header">
                <h3><i class="fas fa-fire"></i> Les dernières nouveautés</h3>
                <p>Les ouvrages les plus récents ajoutés à notre catalogue.</p>
            </div>

            <div class="books-grid">
                <?php if (!empty($livres)): ?>
                    <?php foreach ($livres as $l): 
                        // --- LOGIQUE DE LA COVER (MODIFICATION ICI) ---
                        // 1. On récupère le chemin stocké en base de données
                        $image_bdd = $l['image_url']; 

                        // 2. On vérifie si le fichier existe VRAIMENT dans le dossier uploads
                        // file_exists() vérifie la présence réelle du fichier sur ton ordinateur
                        if (!empty($image_bdd) && file_exists($image_bdd)) {
                            $image_path = $image_bdd;
                        } else {
                            // Si le fichier est introuvable ou vide, on utilise l'image par défaut
                            $image_path = 'uploads/default_cover.jpg';
                        }
                    ?>
                    <article class="book-card">
                        <div class="book-img">
                            <img src="<?= $image_path ?>" alt="Couverture de <?= htmlspecialchars($l['titre']) ?>">
                            <div class="overlay">
                                <a href="details.php?id=<?= $l['id'] ?>" class="btn-view">Voir les détails</a>
                            </div>
                        </div>
                        <div class="book-info">
                            <span class="edition-tag"><?= htmlspecialchars($l['maison_edition'] ?: 'Édition Standard') ?></span>
                            <h4><?= htmlspecialchars($l['titre']) ?></h4>
                            <p class="author">par <strong><?= htmlspecialchars($l['auteur']) ?></strong></p>
                            <div class="card-footer">
                                <span class="stock-status <?= ($l['nombre_exemplaire'] > 0) ? 'in-stock' : 'out-of-stock' ?>">
                                    <i class="fas fa-box"></i> <?= (int)$l['nombre_exemplaire'] ?> en stock
                                </span>
                            </div>
                        </div>
                    </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-msg">
                        <i class="fas fa-info-circle"></i>
                        <p>La bibliothèque est actuellement vide. Rendez-vous en administration pour ajouter des livres.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Bibliothèque D-CLIC - Projet Intermédiaire</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>