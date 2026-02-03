$(document).ready(function(){

    // Ouvrir les modales
    $('#openLogin').click(function(){ $('#loginModal').fadeIn(); });
    $('#openRegister').click(function(){ $('#registerModal').fadeIn(); });

    // Fermer les modales
    $('#closeLogin').click(function(){ $('#loginModal').fadeOut(); });
    $('#closeRegister').click(function(){ $('#registerModal').fadeOut(); });

    // Fermer quand on clique en dehors
    $(window).click(function(e){
        if($(e.target).is('#loginModal')) $('#loginModal').fadeOut();
        if($(e.target).is('#registerModal')) $('#registerModal').fadeOut();
    });

    // AJAX Register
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

    // AJAX Login
    $('#loginForm').submit(function(e){
        e.preventDefault();
        $.ajax({
            url: '../ajax/login.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response){
                $('#loginMsg').text(response.message);
                if(response.status === 'success'){
                    window.location.href = 'cours.php';
                }
            }
        });
    });

});

