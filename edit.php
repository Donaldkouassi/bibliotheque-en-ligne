<?php
require_once 'db.php';
$message = "";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$l = getBookById($id);

if (!$l) {
    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_book'])) {
    
    $image_finale = $l['image_url']; 
    $upload_ok = true;

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        
        if ($_FILES['image_file']['error'] === 0) {
            $nouvelle_image = uploadImage($_FILES['image_file']);
            if ($nouvelle_image) {
                $image_finale = $nouvelle_image;
            }
        } elseif ($_FILES['image_file']['error'] === 1) {
            $message = "<div class='alert error'>L'image est trop lourde (Max 2Mo).</div>";
            $upload_ok = false;
        } else {
            $message = "<div class='alert error'>Erreur technique lors de l'upload.</div>";
            $upload_ok = false;
        }
    }

    if ($upload_ok) {
        $success = updateBook(
            $id, 
            $_POST['titre'], 
            $_POST['auteur'], 
            $_POST['description'], 
            $_POST['maison_edition'], 
            $_POST['nombre_exemplaire'], 
            $image_finale
        );
        
        if ($success) {
        
            header("Location: admin.php?status=updated");
            exit;
        } else {
            $message = "<div class='alert error'>Erreur base de données.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier | <?= htmlspecialchars($l['titre']) ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="main-header">
        <div class="container header-content">
            <div class="logo">
                <a href="admin.php"><i class="fas fa-edit"></i> Modification</a>
            </div>
            <nav>
                <a href="admin.php" class="btn-secondary">Annuler</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <?= $message ?>
        
        <section style="max-width: 600px; margin: 40px auto;">
            <div class="card">
                <h3>Modifier : <?= htmlspecialchars($l['titre']) ?></h3>
                
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Titre</label>
                        <input type="text" name="titre" value="<?= htmlspecialchars($l['titre']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Auteur</label>
                        <input type="text" name="auteur" value="<?= htmlspecialchars($l['auteur']) ?>" required>
                    </div>

                    <div class="form-row" style="display: flex; gap: 15px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Éditeur</label>
                            <input type="text" name="maison_edition" value="<?= htmlspecialchars($l['maison_edition']) ?>">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Stock</label>
                            <input type="number" name="nombre_exemplaire" value="<?= $l['nombre_exemplaire'] ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="5"><?= htmlspecialchars($l['description']) ?></textarea>
                    </div>

                    <div class="form-group" style="background: #f9f9f9; padding: 15px; border-radius: 8px;">
                        <label>Image de couverture</label>
                        <?php if (!empty($l['image_url']) && file_exists($l['image_url'])): ?>
                            <div style="margin-bottom: 10px;">
                                <img src="<?= $l['image_url'] ?>?t=<?= time() ?>" height="80" style="border-radius:4px; border:1px solid #ddd;">
                                <span style="font-size: 0.8rem; color: #666; margin-left: 10px;">Actuelle</span>
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image_file" accept="image/*">
                        <small style="color:#888;">Laisser vide pour conserver l'image actuelle.</small>
                    </div>

                    <button type="submit" name="update_book" class="btn-primary" style="margin-top: 20px;">
                        Enregistrer
                    </button>
                </form>
            </div>
        </section>
    </main>
    <script src="script.js"></script>
</body>
</html>