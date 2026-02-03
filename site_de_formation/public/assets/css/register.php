<link rel="stylesheet" href="assets/css/register.css">

<div class="popup-register">

<head>
        <h3>
         <img 
              style = "height: 50px;
                       width:50px;
                       border-radius:50%" 
              src="assets/images/images%20(16).jpeg">
            <span style="color: rgba(250, 250,250, 0.8);
                         text-transform: uppercase;
                         font-weight: bold">
                La clé de la reussite avec ISAIA
            </span><img 
              style = "height: 50px;
                       width:50px;
                       border-radius:50%" 
              src="assets/images/images%20_8.jpeg">
        </h3>
</head>
    

    
    <h3 style="color: yellow">Inscrivez-vous</h3>
    
    <p>
        Au sein de l’administration, nous tenons à rassurer pleinement toutes les personnes désireuses de suivre les formations proposées par l’encadrement «La Clé de la Réussite».
        Nous vous invitons ainsi à renseigner l’ensemble de vos informations personnelles afin de pouvoir accéder et découvrir les différentes offres de formation (vidéos et supports PDF) relatives à la PACES.
    </p>
    
    <ul> 
        <li>Leçon par module</li> 
        <li>Video et support pdf</li> 
        <li>Exercices sans corrigés</li> 
        <li> Exercices avec corrigés</li> 
    </ul>
    
<br><br>
    
<form id="registerForm" method="post">

    <input type="text" name="nom" placeholder="Nom complet" required><br><br>

    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="tel" name="phone" placeholder="Téléphone" required><br><br>

    <div class="password-box">
        <input type="password" name="password" id="password" placeholder="Mot de passe" required>
        <span class="toggle-password" onclick="togglePassword()">👁</span>
    </div>

    <br>
    <button type="submit">S'inscrire</button>

    <div id="registerMsg"></div>
</form>

</div>



