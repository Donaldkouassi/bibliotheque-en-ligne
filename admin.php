<?php
require_once 'db.php';

$message = "";

// --- 1. TRAITEMENT DES ACTIONS (LOGIQUE PHP) ---

// ACTION : AJOUTER UN LIVRE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    // On utilise la fonction de db.php pour uploader l'image physiquement dans /uploads
    $image_path = uploadImage($_FILES['image_file']);
    
    // On insère les données et le chemin de l'image dans la base de données
    $success = addBook(
        $_POST['titre'],
        $_POST['auteur'],
        $_POST['description'],
        $_POST['maison_edition'],
        $_POST['nombre_exemplaire'],
        $image_path
    );
    
    if ($success) {
        // Redirection PRG (Post/Redirect/Get) pour éviter les doublons au rafraîchissement
        header("Location: admin.php?status=added");
        exit;
    } else {
        $message = "<div class='alert error'>Erreur lors de l'ajout en base de données.</div>";
    }
}

// ACTION : SUPPRIMER UN LIVRE
if (isset($_GET['del'])) {
    $id_a_supprimer = (int)$_GET['del'];
    if (deleteBook($id_a_supprimer)) {
        header("Location: admin.php?status=deleted");
        exit;
    }
}

// --- 2. GESTION DES MESSAGES DE STATUT ---
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'added') $message = "<div class='alert success'><i class='fas fa-check'></i> Livre ajouté avec succès !</div>";
    if ($_GET['status'] == 'deleted') $message = "<div class='alert success'><i class='fas fa-trash'></i> Livre supprimé avec succès !</div>";
    if ($_GET['status'] == 'updated') $message = "<div class='alert success'><i class='fas fa-edit'></i> Livre mis à jour !</div>";
}

// Récupérer la liste complète des livres pour le tableau
$livres = getAllBooks(100); 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | Gestion de la Bibliothèque</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container header-content">
            <div class="logo">
                <a href="index.php"><i class="fas fa-user-shield"></i> Interface Admin</a>
            </div>
            <nav>
                <a href="index.php" class="btn-secondary"><i class="fas fa-eye"></i> Voir le site</a>
                <a href="wishlist.php" class="btn-secondary"><i class="fas fa-heart"></i> Liste lecture</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <div class="message-container">
            <?= $message ?>
        </div>

        <section class="admin-layout">
            
            <div class="card admin-form-card">
                <h3><i class="fas fa-plus-circle"></i> Ajouter un nouvel ouvrage</h3>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Titre de l'œuvre</label>
                        <input type="text" name="titre" placeholder="Ex: Les Misérables" required>
                    </div>
                    <div class="form-group">
                        <label>Auteur</label>
                        <input type="text" name="auteur" placeholder="Ex: Victor Hugo" required>
                    </div>
                    <div class="form-row" style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 2;">
                            <label>Éditeur</label>
                            <input type="text" name="maison_edition" placeholder="Ex: Gallimard">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Quantité</label>
                            <input type="number" name="nombre_exemplaire" value="1" min="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Résumé / Description</label>
                        <textarea name="description" placeholder="Écrivez un court résumé..." rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-image"></i> Image de couverture</label>
                        <input type="file" name="image_file" accept="image/*">
                        <small>Format recommandé : JPG ou PNG</small>
                    </div>
                    <button type="submit" name="add_book" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                        <i class="fas fa-save"></i> Enregistrer en base de données
                    </button>
                </form>
            </div>

            <div class="card admin-list-card">
                <h3><i class="fas fa-list"></i> Inventaire actuel (<?= count($livres) ?> titres)</h3>
                <div class="table-responsive" style="max-height: 550px; overflow-y: auto; border-radius: 8px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Couverture</th>
                                <th>Titre & Auteur</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($livres as $l): 
                                // Vérification physique pour l'aperçu miniature
                                $preview = (!empty($l['image_url']) && file_exists($l['image_url'])) 
                                           ? $l['image_url'] 
                                           : 'uploads/default_cover.jpg';
                            ?>
                            <tr>
                                <td width="60">
                                    <img src="<?= $preview ?>" alt="mini" style="width:45px; height:60px; object-fit:cover; border-radius:4px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: var(--primary);"><?= htmlspecialchars($l['titre']) ?></div>
                                    <div style="font-size: 0.85rem; color: #666;"><?= htmlspecialchars($l['auteur']) ?></div>
                                </td>
                                <td class="actions-cell" style="text-align: center;">
                                    <div style="display: flex; justify-content: center; gap: 15px;">
                                        <a href="edit.php?id=<?= $l['id'] ?>" class="btn-edit" title="Modifier" style="color: #3498db; font-size: 1.1rem;">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="admin.php?del=<?= $l['id'] ?>" class="btn-delete" 
                                           onclick="return confirm('Voulez-vous vraiment supprimer ce livre définitivement ?')" 
                                           title="Supprimer" style="color: #e74c3c; font-size: 1.1rem;">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </section>
    </main>

    <footer class="main-footer" style="margin-top: 50px; text-align: center; padding: 20px; color: #888;">
        <p>&copy; <?= date('Y') ?> - Administration Bibliothèque D-CLIC</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>