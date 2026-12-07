<?php
session_start();

if (!isset($_SESSION["usu_id"])) {
    header("Location: ../Login/index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>LB STORE | Dashboard</title>

    <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link rel="stylesheet" href="../../public/css/bracket.css">
</head>

<body>

    <div class="br-header">
        <div class="br-header-left">
            <h5>LB STORE</h5>
        </div>

        <div class="br-header-right">
            Bienvenido, <?php echo htmlspecialchars($_SESSION["usu_nom"]); ?>

            <a href="../../controller/login.php?op=logout"
                class="btn btn-danger btn-sm mg-l-10">
                Cerrar sesión
            </a>
        </div>
    </div>

    <div class="br-mainpanel">

        <div class="br-pageheader">
            <h5>Dashboard</h5>
        </div>

        <div class="br-pagebody">

            <div class="br-section-wrapper">

                <h4 class="tx-gray-800 mg-b-20">
                    Panel principal
                </h4>

                <p>
                    Bienvenido al Sistema de Ventas LB STORE.
                </p>

            </div>

        </div>

    </div>

</body>

</html>