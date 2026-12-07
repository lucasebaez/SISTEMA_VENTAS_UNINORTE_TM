var tabla;

function init() {
    $("#usuario_form")
        .off("submit.usuario")
        .on("submit.usuario", function(e) {
            guardaryeditar(e);
        });
}

$(document).ready(function(){ 
    tabla=$('#usuario_data').dataTable({
		"aProcessing": true,//Activamos el procesamiento del datatables
	    "aServerSide": true,//Paginación y filtrado realizados por el servidor
	    dom: 'Bfrtip',//Definimos los elementos del control de tabla
	    buttons: [
		            'copyHtml5',
		            'excelHtml5',
		            'csvHtml5',
		            'pdf'
		        ],
        "ajax":{
            url: 'controller/usuario.php?op=listar',
            type : "get",
            dataType : "json",
            error: function(e){
                console.log(e.responseText);	
            }
        },
		"bDestroy": true,
		"responsive": false,
        "scrollX": true,
        "autoWidth": false,
		"bInfo":true,
		"iDisplayLength": 10,//Por cada 10 registros hace una paginación
	    "order": [[ 0, "asc" ]],//Ordenar (columna,orden)
	    "language": {
            "sProcessing":     "Procesando...",
            "sLengthMenu":     "Mostrar _MENU_ registros",
            "sZeroRecords":    "No se encontraron resultados",
            "sEmptyTable":     "Ningún dato disponible en esta tabla",
            "sInfo":           "Mostrando un total de _TOTAL_ registros",
            "sInfoEmpty":      "Mostrando un total de 0 registros",
            "sInfoFiltered":   "(filtrado de un total de _MAX_ registros)",
            "sInfoPostFix":    "",
            "sSearch":         "Buscar:",
            "sUrl":            "",
            "sInfoThousands":  ",",
            "sLoadingRecords": "Cargando...",
            "oPaginate": {
                "sFirst":    "Primero",
                "sLast":     "Último",
                "sNext":     "Siguiente",
                "sPrevious": "Anterior"
            },
            "oAria": {
                "sSortAscending":  ": Activar para ordenar la columna de manera ascendente",
                "sSortDescending": ": Activar para ordenar la columna de manera descendente"
            }
		}
	}).DataTable();
});

// NUEVO USUARIO
$(document).on("click", "#btnNuevo", function() {

    $("#usuario_form")[0].reset();

    $("#usu_id").val("");

    $("#mdltitulo").html("Nuevo Usuario");

    $("#usu_clave").prop("required", true);

    $("#modalmantenimiento").modal("show");

});

function guardaryeditar(e){
     e.preventDefault();

    var formData = new FormData($("#usuario_form")[0]);

    $.ajax({

        url: "controller/usuario.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "json",

        success: function(datos) {

            if (datos.ok) {

                $("#usuario_form")[0].reset();

                $("#modalmantenimiento").modal("hide");

                tabla.ajax.reload(null, false);

                Swal.fire(
                    "Correcto",
                    datos.msg,
                    "success"
                );

            } else {

                Swal.fire(
                    "Atención",
                    datos.msg,
                    "warning"
                );

            }

        },

        error: function(xhr) {

            console.log(xhr.responseText);

            Swal.fire(
                "Error",
                "No se pudo procesar la solicitud.",
                "error"
            );

        }

    });
}

function editar(usu_id){
     $.post(
        "controller/usuario.php?op=mostrar",
        { usu_id: usu_id },
        function(datos) {

            $("#usu_id").val(datos.usu_id);
            $("#usu_nom").val(datos.usu_nom);
            $("#usu_sesion").val(datos.usu_sesion);

            // La contraseña queda vacía al editar
            $("#usu_clave").val("");
            $("#usu_clave").prop("required", false);

            $("#mdltitulo").html("Editar Usuario");

            $("#modalmantenimiento").modal("show");

        },
        "json"
    );
}

function eliminar(usu_id){

    console.log("ID recibido para eliminar:", usu_id);

    Swal.fire({
        title: 'Eliminar usuario',
        text: '¿Desea eliminar este usuario?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true

    }).then((result) => {

        if (result.isConfirmed) {

            $.ajax({
                url: "controller/usuario.php?op=eliminar",
                type: "POST",
                data: {
                    usu_id: usu_id
                },
                dataType: "json",

                success: function(datos) {

                    if (datos.ok) {

                        tabla.ajax.reload(null, false);

                        Swal.fire(
                            'Eliminado',
                            datos.msg,
                            'success'
                        );

                    } else {

                        Swal.fire(
                            'Error',
                            datos.msg,
                            'error'
                        );
                    }
                },

                error: function(xhr) {

                    console.log(xhr.responseText);

                    Swal.fire(
                        'Error',
                        'No se pudo procesar la eliminación.',
                        'error'
                    );
                }
            });
        }
    });
}
init();