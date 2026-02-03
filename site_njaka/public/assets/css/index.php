<?php session_start(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Site de Formation</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="stylesheet" href="assets/css/register.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body>
<header>
    <h1>Site de Formation</h1>
    <button id="openLogin">Connexion</button>
    <button id="openRegister">S'inscrire</button>
</header>

<!-- Modal Login -->
<div id="loginModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeLogin">&times;</span>
        <h2>Connexion</h2>
        <form id="loginForm">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>
        <div id="loginMsg"></div>
    </div>
</div>

<!-- Modal Register -->
<div id="registerModal" class="modal">
    <div class="modal-content">
        <span class="close" id="closeRegister">&times;</span>
        <h2>S'inscrire</h2>
        <form id="registerForm">
            <input type="text" name="nom_complet" placeholder="Nom complet" required>
            <input type="text" name="telephone" placeholder="Téléphone" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
            <button type="submit">S'inscrire</button>
        </form>
        <div id="registerMsg"></div>
    </div>
</div>





<script>
$("#btnLogin").click(function(e){
    e.preventDefault();
    $("#modalContent").load("login.php");
    $("#mainModal").modal("show");
});
$("#btnRegister").click(function(e){
    e.preventDefault();
    $("#modalContent").load("register.php");
    $("#mainModal").modal("show");
});
</script>

<script src="assets/js/script.js"></script>
</body>
</html>
