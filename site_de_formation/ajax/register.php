<?php
require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit;
}

if (
    empty($_POST['nom']) ||
    empty($_POST['email']) ||
    empty($_POST['password'])
) {
    echo "champs_vides";
    exit;
}

$nom = trim($_POST['nom']);
$email = trim($_POST['email']);
$phone = trim($_POST['phone'] ?? '');
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// vérifier email
$check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);

if ($check->rowCount() > 0) {
    echo "email_existe";
    exit;
}

// insertion
$stmt = $pdo->prepare("
    INSERT INTO users (nom, email, phone, password)
    VALUES (?, ?, ?, ?)
");

if ($stmt->execute([$nom, $email, $phone, $password])) {
    echo "ok";
} else {
    echo "erreur";
}

