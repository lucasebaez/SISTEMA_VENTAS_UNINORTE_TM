
var tabla;

$(document).ready(function () {

    // Inicializar formulario
    $("#producto_form")
        .off("submit.producto")
        .on("submit.producto", function (e) {
            guardaryeditar(e);
        });

    // Inicializar DataTable
    tabla = $("#producto_data").DataTable({
 scrollX: true,
    responsive: false,
    autoWidth: false,
        processing: true,
        serverSide: false,

        dom: "Bfrtip",

        buttons: [
            "copyHtml5",
            "excelHtml5",
            "csvHtml5",
            "pdfHtml5"
        ],

        ajax: {
            url: "controller/producto.php?op=listar",
            type: "GET",
            dataType: "json",
            dataSrc: "aaData",

            error: function (xhr, error, thrown) {
                console.error("Error al cargar productos:");
                console.error(xhr.responseText);
            }
        },

        destroy: true,
        responsive: true,
        info: true,
        pageLength: 10,
        order: [[0, "asc"]],

        language: {
            processing: "Procesando...",
            lengthMenu: "Mostrar _MENU_ registros",
            zeroRecords: "No se encontraron resultados",
            emptyTable: "Ningún dato disponible en esta tabla",
            info: "Mostrando _TOTAL_ registros",
            infoEmpty: "Mostrando 0 registros",
            infoFiltered: "(Filtrado de _MAX_ registros)",
            search: "Buscar:",
            loadingRecords: "Cargando...",

            paginate: {
                first: "Primero",
                last: "Último",
                next: "Siguiente",
                previous: "Anterior"
            },

            aria: {
                sortAscending: ": Ordenar ascendentemente",
                sortDescending: ": Ordenar descendentemente"
            }
        }

    });

});

// NUEVO PRODUCTO

$(document).on("click", "#btnNuevo", function (e) {

    e.preventDefault();
    console.log("Clic en Nuevo Registro");

    // Limpiar formulario
    $("#producto_form")[0].reset();

    // Limpiar identificador
    $("#prod_id").val("");

    // Cambiar título del modal
    $("#mdltitulo").text("Nuevo Registro");

    // Abrir modal
    $("#modalmantenimiento").modal("show");

});


// MOSTRAR PRODUCTO PARA EDITAR

function editar(prod_id) {

    $.ajax({

        url: "controller/producto.php?op=mostrar",
        type: "POST",
        data: {
            prod_id: prod_id
        },
        dataType: "json",

        success: function (data) {

            if (data && data.prod_id) {

                // Cargar datos en el formulario
                $("#prod_id").val(data.prod_id);
                $("#prod_nom").val(data.prod_nom);

                // Cambiar título
                $("#mdltitulo").text("Editar Registro");

                // Abrir modal
                $("#modalmantenimiento").modal("show");

            } else {

                Swal.fire(
                    "Error",
                    "No se encontraron los datos del producto.",
                    "error"
                );

            }

        },

        error: function (xhr) {

            console.error(xhr.responseText);

            Swal.fire(
                "Error",
                "No se pudo obtener el producto.",
                "error"
            );

        }

    });

}

// ELIMINAR PRODUCTO


function eliminar(prod_id) {

    Swal.fire({
        title: "¿Estás seguro?",
        text: "El producto será eliminado.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        reverseButtons: true

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: "controller/producto.php?op=eliminar",
                type: "POST",
                data: {
                    prod_id: prod_id
                },
                dataType: "json",

                success: function(respuesta) {

                    if (respuesta.ok) {

                        tabla.ajax.reload(null, false);

                        Swal.fire(
                            "Eliminado",
                            respuesta.msg,
                            "success"
                        );

                    } else {

                        Swal.fire(
                            "Atención",
                            respuesta.msg,
                            "warning"
                        );

                    }
                },

                error: function(xhr) {

                    console.error(xhr.responseText);

                    Swal.fire(
                        "Error",
                        "No se pudo eliminar el producto.",
                        "error"
                    );
                }
            });
        }
    });
}


// GUARDAR / EDITAR PRODUCTO

function guardaryeditar(e) {

    e.preventDefault();

    var prod_nom = $("#prod_nom").val().trim();
    var prod_id = $("#prod_id").val();

    // Validar nombre
    if (prod_nom === "") {

        Swal.fire(
            "Atención",
            "Debe ingresar el nombre del producto.",
            "warning"
        );

        return;
    }

    // Determinar operación
    var mensaje = prod_id === ""
        ? "Producto registrado correctamente."
        : "Producto actualizado correctamente.";

    var formData = new FormData($("#producto_form")[0]);

    $.ajax({

        url: "controller/producto.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",

        success: function(respuesta) {

            if (respuesta.ok) {

                $("#producto_form")[0].reset();

                $("#modalmantenimiento").modal("hide");

                tabla.ajax.reload(null, false);

                Swal.fire(
                    "Correcto",
                    mensaje,
                    "success"
                );

            } else {

                Swal.fire(
                    "Atención",
                    respuesta.msg,
                    "warning"
                );

            }

        },

        error: function(xhr) {

            console.error(xhr.responseText);

            Swal.fire(
                "Error",
                "No se pudo guardar el producto.",
                "error"
            );

        }

    });

}