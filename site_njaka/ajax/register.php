<?php
header('Content-Type: application/json');
include "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_complet = trim($_POST['nom_complet']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $mot_de_passe = trim($_POST['mot_de_passe']);

    // Vérifier email déjà utilisé
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'error', 'message' => 'Email déjà utilisé.']);
        exit;
    }

    $hashed_password = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (nom_complet, telephone, email, mot_de_passe) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$nom_complet, $telephone, $email, $hashed_password])) {
        echo json_encode(['status' => 'success', 'message' => 'Inscription réussie.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Erreur serveur.']);
    }
}
?>
