<h2>S'inscrire</h2>
<form id="registerForm">
    <input type="text" name="nom_complet" placeholder="Nom complet" required>
    <input type="text" name="telephone" placeholder="Téléphone" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    <button type="submit">S'inscrire</button>
</form>

<div id="registerMsg"></div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
$('#registerForm').submit(function(e){
    e.preventDefault();
    $.ajax({
        url: '../ajax/register.php',
        type: 'POST',
        data: $(this).serialize(),
        success: function(response){
            $('#registerMsg').text(response.message);
            if(response.status === 'success'){
                $('#registerForm')[0].reset();
            }
        }
    });
});
</script>



