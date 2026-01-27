<?php
require_once 'db.php';

$message = "";

// --- 1. ACTION : RETIRER UN LIVRE DE LA LISTE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_book'])) {
    $id_livre = (int)$_POST['book_id'];
    
    // On utilise l'ID lecteur 1 par défaut pour le projet
    if (removeFromWishlist($id_livre, 1)) {
        $message = "<div class='alert success'><i class='fas fa-check-circle'></i> Le livre a bien été retiré de votre liste.</div>";
    } else {
        $message = "<div class='alert error'><i class='fas fa-exclamation-triangle'></i> Erreur lors de la suppression.</div>";
    }
}

// --- 2. RÉCUPÉRATION DES DONNÉES ---
// On récupère les livres présents dans la table liste_lecture pour le lecteur 1
$wishlist = getWishlist(1);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Liste de Lecture | D-CLIC Library</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container header-content">
            <div class="logo">
                <a href="index.php"><i class="fas fa-book-reader"></i> D-CLIC Library</a>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="wishlist.php" class="active">Ma Liste</a></li>
                    <li><a href="admin.php" class="admin-link">Administration</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="container page-wishlist">
        <header class="page-header">
            <h1><i class="fas fa-heart" style="color: #e74c3c;"></i> Ma Liste de Lecture</h1>
            <p>Retrouvez ici les ouvrages que vous avez sélectionnés pour plus tard.</p>
        </header>

        <div class="message-container">
            <?= $message ?>
        </div>

        <?php if (!empty($wishlist)): ?>
            <div class="wishlist-grid">
                <?php foreach ($wishlist as $item): 
                    // Gestion de la couverture (Cover)
                    $image_display = (!empty($item['image_url']) && file_exists($item['image_url'])) 
                                     ? $item['image_url'] 
                                     : 'uploads/default_cover.jpg';
                ?>
                    <article class="wishlist-item card">
                        <div class="item-image">
                            <img src="<?= $image_display ?>" alt="Couverture">
                        </div>
                        
                        <div class="item-content">
                            <div class="item-header">
                                <h3><?= htmlspecialchars($item['titre']) ?></h3>
                                <p class="author">de <strong><?= htmlspecialchars($item['auteur']) ?></strong></p>
                            </div>
                            
                            <div class="loan-info">
                                <div class="info-tag">
                                    <i class="far fa-calendar-plus"></i> 
                                    <span>Ajouté le : <?= date('d/m/Y', strtotime($item['date_emprunt'])) ?></span>
                                </div>
                                <div class="info-tag alert-date">
                                    <i class="far fa-clock"></i> 
                                    <span>À lire avant le : <strong><?= date('d/m/Y', strtotime($item['date_retour'])) ?></strong></span>
                                </div>
                            </div>

                            <div class="item-actions">
                                <a href="details.php?id=<?= $item['id'] ?>" class="btn-view-details">
                                    <i class="fas fa-eye"></i> Voir la fiche
                                </a>
                                
                                <form method="POST" class="remove-form">
                                    <input type="hidden" name="book_id" value="<?= $item['id'] ?>">
                                    <button type="submit" name="remove_book" class="btn-remove" onclick="return confirm('Voulez-vous retirer ce livre de votre liste ?')">
                                        <i class="fas fa-trash-alt"></i> Retirer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h2>Votre liste est vide</h2>
                <p>Parcourez notre catalogue pour ajouter des livres qui vous intéressent.</p>
                <a href="index.php" class="btn-primary">Découvrir les livres</a>
            </div>
        <?php endif; ?>
    </main>

    <footer class="main-footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Bibliothèque D-CLIC - Projet Niveau Intermédiaire</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>