<?php
$host = 'localhost';
$dbname = 'bibliotheque_projet_semaine_6';
$username = 'root';
$password = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

function uploadImage($file) {
    if (isset($file) && $file['error'] === 0) {
        $uploadDir = 'uploads/';
        if (!file_exists($uploadDir)) { 
            mkdir($uploadDir, 0777, true); 
        }
        
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $newFilename = "cover_" . time() . "_" . uniqid() . '.' . $extension;
        $targetPath = $uploadDir . $newFilename;

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            return $targetPath;
        }
    }
    return 'uploads/default_cover.jpg';
}

function getAllBooks($limit = 100) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM livres ORDER BY id DESC LIMIT ?");
    $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getBookById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([(int)$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function searchBooks($query) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM livres WHERE titre LIKE ? OR auteur LIKE ?");
    $stmt->execute(["%$query%", "%$query%"]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function addBook($titre, $auteur, $desc, $edit, $stock, $img) {
    global $pdo;
    $sql = "INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire, image_url) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$titre, $auteur, $desc, $edit, (int)$stock, $img]);
}

function updateBook($id, $titre, $auteur, $desc, $edit, $stock, $img) {
    global $pdo;
    $sql = "UPDATE livres SET titre=?, auteur=?, description=?, maison_edition=?, nombre_exemplaire=?, image_url=? WHERE id=?";
    return $pdo->prepare($sql)->execute([$titre, $auteur, $desc, $edit, (int)$stock, $img, (int)$id]);
}

function deleteBook($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM livres WHERE id = ?");
    return $stmt->execute([(int)$id]);
}

function addToWishlist($id_livre, $id_lecteur = 1) {
    global $pdo;
    $check = $pdo->prepare("SELECT id FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
    $check->execute([(int)$id_livre, (int)$id_lecteur]);
    if ($check->rowCount() > 0) return false;
    
    $date_e = date('Y-m-d');
    $date_r = date('Y-m-d', strtotime('+14 days'));
    
    $stmt = $pdo->prepare("INSERT INTO liste_lecture (id_livre, id_lecteur, date_emprunt, date_retour) VALUES (?, ?, ?, ?)");
    return $stmt->execute([(int)$id_livre, (int)$id_lecteur, $date_e, $date_r]);
}

function getWishlist($id_lecteur = 1) {
    global $pdo;
    $sql = "SELECT l.*, wl.date_emprunt, wl.date_retour 
            FROM liste_lecture wl 
            JOIN livres l ON wl.id_livre = l.id 
            WHERE wl.id_lecteur = ? 
            ORDER BY wl.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([(int)$id_lecteur]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function removeFromWishlist($id_livre, $id_lecteur = 1) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM liste_lecture WHERE id_livre = ? AND id_lecteur = ?");
    return $stmt->execute([(int)$id_livre, (int)$id_lecteur]);
}