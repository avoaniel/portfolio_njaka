<h3>Connexion</h3>
<form id="loginForm">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Mot de passe" required><br><br>
    <button type="submit">Connexion</button>
    <div id="loginMsg"></div>
</form>

<script>
$("#loginForm").submit(function(e){
    e.preventDefault();
    $.post("/ajax/login.php", $(this).serialize(), function(res){
        if(res==="ok"){
            window.location.href="cours.php";
        } else if(res==="champs_vides") {
            $("#loginMsg").html("<span style='color:red'>Veuillez remplir tous les champs</span>");
        } else {
            $("#loginMsg").html("<span style='color:red'>Email ou mot de passe incorrect</span>");
        }
    });
});
</script>
