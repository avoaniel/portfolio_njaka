<?php
session_start();
include "../config/database.php";

$db->prepare(
 "INSERT INTO payments (user_id,montant,methode,status)
  VALUES (?,?,?,'pending')"
)->execute([
 $_SESSION['user_id'],
 $_POST['montant'],
 $_POST['mode']
]);

echo "commande enregistrée";


<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION['user_id'])) {
    exit("Non autorisé");
}

$stmt = $db->prepare(
  "INSERT INTO payments (user_id, montant, methode, status)
   VALUES (?, ?, ?, 'pending')"
);

$stmt->execute([
  $_SESSION['user_id'],
  $_POST['montant'],
  $_POST['mode']
]);

echo "ok";
