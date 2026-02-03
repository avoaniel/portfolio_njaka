<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cours</title>
</head>
<body>
<h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['nom_complet']); ?> !</h1>
<p>Voici vos formations :</p>

<ul>
    <li>Formation gratuite 1</li>
    <li>Formation gratuite 2</li>
    <li>Formation payante 1</li>
</ul>
<a href="logout.php">Se déconnecter</a>
</body>
</html>

