
<?php include "../includes/header.php"; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>La clé de la réussite</title>
    <link rel="stylesheet" href="assets/css/style.css">

</head>
<body>

<header>
    <header class="fixed">
    <div class="header">
        <div class="logos1">
            <h3>
                <img src="assets/images/images%20(20).jpeg">
                La clé de la reussite
            </h3>
        </div>

        <div class="navbar">
            <nav>
                <ul>
                <!-- SOLOINA POPUP -->
                <li><a href="#1" >A propos</a></li>
                <li><a href="#2" >Temoignages</a></li>
                <li><a href="#3" >Contact</a></li>
                <li><a href="#" id="btnLogin">Se connecter</a></li>
                <li><a href="#" id="btnRegister">S'inscrire</a></li>
                    

                </ul>
            </nav>
        </div>
    </div>
    </header>
    
<body>
<!-- CONTENEUR POPUP -->
<div id="popupContainer"></div>

<script>
document.getElementById("btnLogin").addEventListener("click", function(e){
    e.preventDefault();

    fetch("login.php")
        .then(res => res.text())
        .then(html => {
            document.getElementById("popupContainer").innerHTML = html;

            const modal = document.getElementById("modal");
            const overlay = document.getElementById("overlay");
            const close = document.getElementById("closeModal");
            const toggle = document.getElementById("togglePwd");
            const pwd = document.getElementById("password");

            modal.style.display = "block";
            overlay.style.display = "block";

            close.onclick = overlay.onclick = () => {
                modal.remove();
                overlay.remove();
            };

            toggle.onclick = () => {
                pwd.type = pwd.type === "password" ? "text" : "password";
            };

            document.getElementById("loginForm").onsubmit = function(ev){
                ev.preventDefault();
                document.getElementById("loginMsg").innerHTML =
                    "<span style='color:lightgreen'>Connexion envoyée</span>";
            };
        });
});
</script>






<!-- ================= CONTENU SITE (TSY VOAKASIKA) ================= -->

<section class="main">
    <div class="conseil">
        <h2>
            Préparez-vous bien et efficacement avec <br>
            notre encadrement intitulé
            <span style="color: deepskyblue"><strong>la clé de la réussite</strong></span>
            <br>
            programmé par
            <span style="color: green"><strong>ISAIA EMMANUEL</strong></span>
        </h2>
    </div>
    <div class="div1">
        <ul class="image">
            <li><img src = "assets/images/images%20(22).jpeg" /></li>
            <li><img src = "assets/images/images%20(21).jpeg" /></li>
            <li><img src = "assets/images/images%20(23).jpeg" /></li>

        </ul>
    </div>
</section>

<section class="section2" id="1">
    <h1>A propos</h1>
    <h2>1- Fondation et but de ce cours:</h2>
    <p>"La clé de la reussite" est un cours d'encadrement fondé par Mr TINAHINJANAHARY ISAIA EMMANUEL, un bon étudiant en Médecine, classe de 5ème année. Le but c'est de bien préparer les cadét(e)s aimé(e)s à assister le concours d'entrer en 2ème année.</p>
    
    <ul class="image2">
        <li><img src="assets/images/images%20(27).jpeg"  /></li>
        <li><img src="assets/images/images%20(28).jpeg"  /></li>
    </ul>
    
    <p>Entrer en première année de Médecine par concours est une épreuve qui dépasse les forces humaines ordinaires.
Face à une sélection aussi sévère, il est normal de ressentir la peur, le doute et la fatigue.
Mais souvenez-vous que Dieu ne place jamais un combat sur votre chemin sans vous donner la capacité de le surmonter.
Chaque jour de travail est une prière silencieuse portée par l’effort et la persévérance.
Même lorsque vous vous sentez faibles, votre détermination est déjà une force.
Ce concours n’est pas seulement académique, il est aussi spirituel et moral.
La foi vous aide à tenir lorsque le courage humain s’épuise.
Croyez que chaque sacrifice que vous faites aujourd’hui a un sens profond.
Dieu voit vos efforts, même ceux que personne d’autre ne remarque.
Parmi les 500 candidats environ, au plus, seuls 50 seront retenus, mais chacun de vous est déjà précieux.
La réussite appartient à ceux qui avancent avec patience, humilité et confiance.
L’encadrement <span style="color: blue; font-size: 30px; font-weight: bold">« La Clé de la Réussite avec Mr Isaia »</span> ne vous laissera jamais seuls dans ce parcours difficile.
Nous nous engageons à vous accompagner, à vous guider et à vous soutenir à chaque étape.
À travers nos cours, nos conseils et notre suivi, nous mettons tout en œuvre pour votre réussite.
Lorsque le découragement apparaît, souvenez-vous que vous êtes entourés et soutenus.
La connaissance sans accompagnement est lourde, mais avec un bon encadrement, elle devient lumière.
Ayez confiance en Dieu, en votre travail et en ceux qui vous accompagnent.
Chaque difficulté surmontée vous rapproche du rêve que vous portez dans votre cœur.
Marchez avec foi, discipline et persévérance.
Avec <span style="color: blue; font-size: 30px; font-weight: bold">l’aide de Dieu </span>et l’encadrement <span style="color: blue; font-size: 30px; font-weight: bold">« La Clé de la Réussite avec Mr Isaia »</span>, vous n’êtes jamais seuls sur le chemin de la réussite. </p>
    
    <ul class="image2">
        <li><img src="assets/images/images%20(25).jpeg"  /></li>
        <li><img src="assets/images/images%20(26).jpeg"  /></li>
    </ul>
    
    
    <h3>Ny asa fitsaboana (tsara ho fantatr'ireo vao hiditra ho isan'ny ekipa)</h3>
    <p>
        Ny asa dokotera dia iray amin’ireo asa masina indrindra eto an-tany.
Izy io dia asa mifandray mivantana amin’ny aina sy ny fahasalaman’ny olombelona.
Tsy fahalalana fotsiny no takiany, fa fo feno fitiavana sy fahatsapana lalina.
Ny dokotera dia olona ianteheran’ny marary amin’ny fotoan-tsarotra indrindra.
Rehefa marary ny olona dia mitady fanantenana, ary ny dokotera no mitondra izany.
Asa mitaky faharetana sy fahavononana hanao sorona izy ity.
Indraindray dia tsy ampy torimaso ny dokotera, nefa tsy maintsy mifoha hanavotra aina.
Tsy maintsy mitandrina amin’ny teny sy ny fihetsika rehetra izy.
Ny teny iray diso dia mety hampatahotra marary iray.
Ny fanapahan-kevitra iray dia mety hanova fiainan’olona iray manontolo.
Izany no maha saro-pady ny asan’ny dokotera.
Mila fahendrena sy fahatoniana amin’ny toe-javatra rehetra izy.
Mila mahay mihaino alohan’ny miteny ny dokotera tsara.
Mila mahay mandray ny fijalian’ny hafa ao am-pony izy.
Na eo aza ny havizanana dia tsy mahazo maneho izany amin’ny marary izy.
Ny fahatokisan’ny marary dia tahiry sarobidy tsy azo atao tsinontsinona.
Tsy maintsy mitazona ny tsiambaratelon’ny marary ny dokotera.
Ny fanajana ny hasin’ny olona dia fototra ijoroan’ny asany.
Ny dokotera dia tsy mitsabo vatana ihany fa koa fanahy.
Indraindray dia fiteny mamy sy teny fampiononana no fanafody mahery indrindra.
Tsy mora ny lalana mankany amin’ny maha dokotera.
Fandalinana lalina sy ady mafy no lalovany.
Betsaka ny fanadinana sy fitsapana saina sedrainy.
Saingy ireo rehetra ireo dia fanomanana ho amin’ny andraikitra lehibe.
Ny dokotera dia mpanompon’ny fiaraha-monina.
Asa natao ho an’ny hafa mihoatra noho ny ho an’ny tena.
Ny fahombiazan’ny marary dia fahombiazany koa.
Ny fahasitranan’ny olona iray dia valin’ny ezaka nataony.
Ny asa dokotera dia asa mitondra voninahitra sy hasina.
Saingy miaraka amin’izany dia enta-mavesatra lehibe koa.
Tsy maintsy mahay mandanjalanja ny saina sy ny fo ny dokotera.
Mila mitandrina hatrany amin’ny fianarany izy.
Ny fivoaran’ny fitsaboana dia mitaky fianarana tsy tapaka.
Ny dokotera tsara dia mianatra mandra-pahafatiny.
Asa iainana amin’ny fahamarinana sy ny fanetren-tena izy ity.
Ny dokotera dia mpitondra fanantenana eo anivon’ny fahoriana.
Ny asany dia porofon’ny fitiavana ny aina.
Izany rehetra izany no maha tsara ny asa dokotera.
Ary izany koa no maha saro-pady sy maha mendri-kaja azy.
    
    </p>

   <ul class="image">
            <li><img src = "assets/images/images%20(29).jpeg" /></li>
            <li><img src = "assets/images/depositphotos_550988602-stock-photo-mature-woman-recovering-illness-while.jpg" /></li>
            <li><img src = "assets/images/MAC-website-7458.jpg" /></li>

    </ul>
    
    <h2>2- Lieu et horaire:</h2>
    <h3><span style="color: blue; font-size: 30px; font-weight: bold">EPP TANAMBAO MORAFENO</span></h3>
    <p>Manasa anao am-pifaliana izahay hanatevin-daharana ny encadrement <span style="color: blue; font-size: 30px; font-weight: bold">«La Clé de la Réussite»</span>.Omenay anao daholo ny teknika rehetra hianaranao ny lesona, omenay anao ihany koa ny <span style="color: blue; font-size: 30px; font-weight: bold"> Lesona feno sy fampiasana</span> isaky ny module.
    Ny fampianarana dia tanterahina ao amin’ny <span style="color: blue; font-size: 30px; font-weight: bold">EPP Tanambao Morafeno</span>, toerana mora hatonina sy milamina.
    Nofidianay manokana ny ora mba hifanaraka amin’ny fandaharam-potoanan’ny rehetra.
    Noho izany dia manomboka amin’ny <span style="color: blue; font-size: 30px; font-weight: bold">6 ora hariva</span> ny fampianarana.Izany dia ahafahan’ny mpianatra sy ny mpiasa rehetra mandray anjara.
    Ny fotoam-pianarana dia maharitra hatramin’ny <span style="color: blue; font-size: 30px; font-weight: bold"> 8 ora alina</span> amin’ny ankapobeny.Raha misy fiovana manokana dia hampahafantarina mialoha ianareo.Ny tanjonay dia ny hanomezana fahafahana mitovy ho an’ny rehetra hianatra tsara.Miandry anao izahay mba hiara-handroso amin’ny lalana mankany amin’ny fahombiazana.Tongava maro fa ny fahombiazanao no laharam-pahamehanay. </p>
    <img src="assets/images/aid.jpg" style = "width: 800px; height: 500px; text-aling: center"/><br><br><br>
    
    <h4 style="font-weight: bold; color: linear-gradient(90deg,#0f2027,#203a43,#2c5364); font-size: 30px">Venez nombreux</h4>
</section>

<section class="temoignage" id="2">
    <h1><span style="color: blue; font-size: 30px; font-weight: bold">Temoignages</span></h1>
    <h3>Participants de l'année dernière :</h3>
<div class="contact-grid">
    <div class="">
        <p><img src = "assets/images/gilbert.jpg">  GILBERET André <a href="#"> Voir et écouter</a></p>
    </div>
    
    <div class="">
        <p><img src = "assets/images/daniella.jpg">  Daniellah <a href="#"> Voir et écouter</a></p> 
    </div>
    
    <div class="">
        <p><img src = "assets/images/njaka.jpg">  ANDRIAMANJAKA Fanomezantsoa<a href="#"> Voir et écouter</a></p>
    </div>
    
    <div class="">
        <p><img src = "assets/images/mamy.jpg">  RAKOTOARSON Maminirina <a href="#"> Voir et écouter</a></p>
    </div>
 
    <div class="">
        <p><img src = "assets/images/said.jpg">  SAID ALI <a href="#"> Voir et écouter</a></p>
    </div>
     
    <div class="">
        <p><img src = "assets/images/tandra.jpg">  TANDRA Mihamina <a href="#"> Voir et écouter</a></p>
    </div>
W</div>
</section>

<section class="contact" id="3">
  <div class="contact-container">
    <h2>Contactez-nous</h2>

    <form class="contact-form">

      <div class="contact-grid">
        <div class="input-group">
          <label>Nom</label>
          <input type="text" placeholder="Votre nom" required>
        </div>

        <div class="input-group">
          <label>Prénom</label>
          <input type="text" placeholder="Votre prénom" required>
        </div>

        <div class="input-group">
          <label>Email</label>
          <input type="email" placeholder="exemple@email.com" required>
        </div>

        <div class="input-group">
          <label>Téléphone</label>
          <input type="tel" placeholder="+261 ..." required>
        </div>
      </div>

      <div class="message">
        <label>Message</label>
        <textarea placeholder="Votre message..." required></textarea>
      </div>

      <button type="submit" class="button">Envoyer le message</button>

    </form>
  </div>
</section>


<footer>
    <h2>La clé de la réussite avec ISAIA</h2>
    <p>copyright @ 2026</p>
</footer>


<div id="popupContainer"></div>
<script src="assets/js/script.js"></script>
</body>
</html>
