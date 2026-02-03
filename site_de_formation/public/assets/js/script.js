/*$(document).ready(function () {

    $("#registerForm").on("submit", function (e) {
        e.preventDefault();

        let data = $(this).serialize();

        $.ajax({
            url: "../ajax/register.php",
            type: "POST",
            data: data,
            success: function (res) {
                if (res === "ok") {
                    $("#registerMsg").html("<span style='color:green'>Inscription réussie</span>");
                    $("#registerForm")[0].reset();
                } else if (res === "email_existe") {
                    $("#registerMsg").html("<span style='color:red'>Email déjà utilisé</span>");
                } else {
                    $("#registerMsg").html("<span style='color:red'>Erreur d'inscription</span>");
                }
            }
        });

    });

});
*/
document.getElementById("btnLogin").addEventListener("click", function (e) {
    e.preventDefault();

    fetch("../../login.php")
        .then(response => response.text())
        .then(html => {
            document.getElementById("popupContainer").innerHTML = html;

            const modal = document.getElementById("modal");
            const overlay = document.getElementById("overlay");
            const close = document.getElementById("closeModal");
            const togglePwd = document.getElementById("togglePwd");
            const password = document.getElementById("password");

            modal.style.display = "block";
            overlay.style.display = "block";

            close.onclick = overlay.onclick = () => {
                modal.remove();
                overlay.remove();
            };

            togglePwd.onclick = () => {
                password.type =
                    password.type === "password" ? "text" : "password";
            };

            document.getElementById("loginForm").onsubmit = function (ev) {
                ev.preventDefault();
                document.getElementById("loginMsg").innerHTML =
                    "<span style='color:lightgreen'>Formulaire envoyé</span>";
            };
        });
});

