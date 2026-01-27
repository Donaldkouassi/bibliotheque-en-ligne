<?php
require_once 'db.php';

// 1. Récupération sécurisée de l'ID via l'URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$l = getBookById($id);

// Si le livre n'existe pas en base de données, on redirige vers l'accueil
if (!$l) {
    header('Location: index.php');
    exit;
}

// 2. Gestion de l'action : Ajouter à la liste de lecture
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_wish'])) {
    // Note : On utilise l'ID lecteur 1 par défaut pour ce projet test
    if (addToWishlist($l['id'], 1)) {
        $message = "<div class='alert success'><i class='fas fa-check-circle'></i> Super ! Ce livre a été ajouté à votre liste de lecture.</div>";
    } else {
        // Le livre est déjà présent ou une erreur est survenue
        $message = "<div class='alert info'><i class='fas fa-info-circle'></i> Ce livre figure déjà dans votre liste.</div>";
    }
}

// --- 3. GESTION DE LA COVER AVEC VÉRIFICATION PHYSIQUE ---
// On récupère le chemin stocké
$image_bdd = $l['image_url']; 

// On vérifie si le chemin n'est pas vide ET si le fichier existe vraiment dans /uploads
if (!empty($image_bdd) && file_exists($image_bdd)) {
    $image_display = $image_bdd;
} else {
    // Si le fichier est introuvable sur le disque, on utilise l'image par défaut
    $image_display = 'uploads/default_cover.jpg';
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($l['titre']) ?> | D-CLIC Library</title>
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

    <main class="container page-details">
        <div class="message-container">
            <?= $message ?>
        </div>

        <div class="details-card">
            <div class="back-navigation">
                <a href="index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Retour à la galerie</a>
            </div>

            <div class="details-flex">
                <div class="details-image">
                    <img src="<?= $image_display ?>" alt="Couverture de <?= htmlspecialchars($l['titre']) ?>">
                    <div class="stock-badge <?= ($l['nombre_exemplaire'] > 0) ? 'in-stock' : 'out-of-stock' ?>">
                        <i class="fas <?= ($l['nombre_exemplaire'] > 0) ? 'fa-check' : 'fa-times' ?>"></i>
                        <?= ($l['nombre_exemplaire'] > 0) ? 'Disponible en rayon' : 'Indisponible' ?>
                    </div>
                </div>

                <div class="details-info">
                    <h1 class="book-title"><?= htmlspecialchars($l['titre']) ?></h1>
                    <p class="book-author">Un ouvrage de <span><?= htmlspecialchars($l['auteur']) ?></span></p>
                    
                    <div class="book-metadata">
                        <div class="meta-item">
                            <i class="fas fa-building"></i>
                            <div>
                                <strong>Éditeur</strong>
                                <p><?= htmlspecialchars($l['maison_edition'] ?: 'Édition non spécifiée') ?></p>
                            </div>
                        </div>
                        <div class="meta-item">
                            <i class="fas fa-cubes"></i>
                            <div>
                                <strong>Quantité disponible</strong>
                                <p><?= (int)$l['nombre_exemplaire'] ?> exemplaires</p>
                            </div>
                        </div>
                    </div>

                    <div class="book-description">
                        <h3><i class="fas fa-align-left"></i> Résumé de l'œuvre</h3>
                        <p><?= nl2br(htmlspecialchars($l['description'] ?: 'Aucun résumé n\'a été rédigé pour ce livre.')) ?></p>
                    </div>

                    <form method="POST" class="details-action-form">
                        <button type="submit" name="add_wish" class="btn-add-wishlist">
                            <i class="fas fa-heart"></i> Ajouter à ma liste de lecture
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Bibliothèque D-CLIC - Projet Niveau Intermédiaire</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>