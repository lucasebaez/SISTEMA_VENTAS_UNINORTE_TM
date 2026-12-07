
$(document).on("submit", "#login_form", function (e) {

    e.preventDefault();

    $.ajax({
        url: "../../controller/login.php?op=login",
        type: "POST",
        data: {
            usu_sesion: $("#usu_sesion").val(),
            usu_clave: $("#usu_clave").val()
        },
        dataType: "json",

        success: function (respuesta) {

            if (respuesta.ok) {

                window.location.href = "../../index.php";
            } else {

                $("#login_mensaje").html(
                    '<div class="alert alert-danger">' +
                    respuesta.msg +
                    '</div>'
                );

            }
        },

        error: function (xhr) {

            console.error(xhr.responseText);

            $("#login_mensaje").html(
                '<div class="alert alert-danger">' +
                'Ocurrió un error al iniciar sesión.' +
                '</div>'
            );

        }
    });

});
