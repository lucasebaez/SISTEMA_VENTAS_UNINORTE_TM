<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Evitar que el navegador almacene páginas protegidas
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");

// Verificar si el usuario inició sesión
if (!isset($_SESSION['usu_id'])) {
    header("Location: view/login/index.php");
    exit();
}

// Obtener la vista solicitada
$vista = isset($_GET['view']) ? $_GET['view'] : 'Home';

// Vistas permitidas
$vistasPermitidas = ['Home', 'Productos', 'Usuarios'];

if (!in_array($vista, $vistasPermitidas, true)) {
    $vista = 'Home';
}

// Conexión y modelo de Productos
require_once("config/conexionusuario.php");
require_once("model/Producto.php");

// Crear objeto Producto
$producto = new Producto();

// Obtener estadísticas
$estadisticas = $producto->get_product_stats();

$activos = (int) ($estadisticas['activos'] ?? 0);
$inactivos = (int) ($estadisticas['inactivos'] ?? 0);
$total = (int) ($estadisticas['total'] ?? 0);
?>

<!DOCTYPE html>
<html lang="es">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="Sistema de Ventas">
    <meta name="author" content="Sistema de Ventas - UniNorte">

    <title>Sistema de Ventas</title>

    <!-- Vendor CSS -->
    <link href="public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link href="public/lib/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
    <link href="public/lib/jquery-switchbutton/jquery.switchButton.css" rel="stylesheet">
    <link href="public/lib/datatables/jquery.dataTables.css" rel="stylesheet">

    <!-- Bracket CSS -->
    <link rel="stylesheet" href="public/css/bracket.css">
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="public/css/personalizado.css">
</head>


<body>

    <!-- SIDEBAR -->
    <div class="br-sideleft overflow-y-auto">

        <div class="br-logo">
            <a href="index.php?view=Home">
                <span>[</span> LB STORE <span>]</span>
            </a>
        </div>

        <label class="sidebar-label">
            NAVEGACIÓN
        </label>

        <div class="br-sideleft-menu">

            <a href="index.php?view=Home" class="br-menu-link">
                <i class="menu-item-icon icon ion-ios-home-outline tx-24"></i>
                <span class="menu-item-label">Dashboard</span>
            </a>

            <a href="#" class="br-menu-link with-sub <?php echo in_array($vista, ['Productos', 'Usuarios']) ? 'show-sub' : ''; ?>">
                <i class="menu-item-icon icon ion-ios-gear-outline tx-24"></i>
                <span class="menu-item-label">Mantenimiento</span>
            </a>

            <ul class="br-menu-sub nav flex-column" style="<?php echo in_array($vista, ['Productos', 'Usuarios']) ? 'display: block;' : ''; ?>">
                <li class="nav-item">
                    <a href="index.php?view=Productos" class="nav-link">
                        Productos
                    </a>
                </li>

                <li class="nav-item">
                    <a href="index.php?view=Usuarios" class="nav-link">
                        Usuarios
                    </a>
                </li>
            </ul>

            <a href="controller/login.php?op=logout" class="br-menu-link">
                <i class="menu-item-icon icon ion-log-out tx-24"></i>
                <span class="menu-item-label">Cerrar sesión</span>
            </a>

        </div>


        <br>
        <label class="sidebar-label">
            Sistema de Ventas - UniNorte
        </label>
    </div>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="br-mainpanel">



        <!-- BARRA SUPERIOR: SOLO DASHBOARD -->
        <div class="br-header">
            <div class="br-header-left">
                <div class="navicon-left">
                    <a href="#" id="btnLeftMenu" class="br-header-menu-link">
                        <i class="icon ion-navicon-round"></i>
                    </a>
                </div>
            </div>


            <div class="br-header-right">
                <nav class="nav">
                    <div class="dropdown">

                        <a href="#" class="nav-link nav-link-profile"
                            data-toggle="dropdown">

                            <span class="logged-name">
                                <?php echo htmlspecialchars($_SESSION['usu_nom']); ?>
                            </span>

                            <i class="fa fa-angle-down mg-l-5"></i>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right">

                            <h6 class="dropdown-header">
                                Mi cuenta
                            </h6>

                            <a href="#" class="dropdown-item">
                                <i class="fa fa-user mg-r-10"></i>
                                Mi perfil
                            </a>

                            <a href="#" class="dropdown-item">
                                <i class="fa fa-cog mg-r-10"></i>
                                Configuración
                            </a>

                            <a href="#" class="dropdown-item">
                                <i class="fa fa-lock mg-r-10"></i>
                                Seguridad
                            </a>

                            <a href="#" class="dropdown-item">
                                <i class="fa fa-question-circle mg-r-10"></i>
                                Ayuda
                            </a>

                            <div class="dropdown-divider"></div>

                            <!-- <a href="controller/login.php?op=logout"
                                    class="dropdown-item">
                                    <i class="fa fa-power-off mg-r-10"></i>
                                    Cerrar sesión
                                </a> -->

                        </div>
                    </div>
                </nav>
            </div>

        </div>


        <?php if ($vista === 'Home') { ?>

            <!-- CONTENIDO DEL DASHBOARD -->
            <div class="br-pagetitle pd-x-15 pd-y-10 mg-t-25 mg-b-15">

                <div>
                    <h4>Dashboard</h4>
                    <p class="mg-b-0">Panel principal del Sistema de Ventas</p>
                </div>
            </div>

            <div class="br-pagebody">
                <div class="row row-sm mx-0">

                    <div class="col-xl-4 col-md-4 col-sm-12 mb-3 px-2">
                        <div class="bg-success rounded overflow-hidden">
                            <div class="pd-25">
                                <h3 class="tx-white"><?php echo $activos; ?></h3>
                                <p class="tx-white mg-b-0">Productos activos</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-4 col-sm-12 mb-3  px-2">
                        <div class="bg-danger rounded overflow-hidden">
                            <div class="pd-25">
                                <h3 class="tx-white"><?php echo $inactivos; ?></h3>
                                <p class="tx-white mg-b-0">Productos inactivos</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-4 col-sm-12 mb-3 px-2">
                        <div class="bg-primary rounded overflow-hidden">
                            <div class="pd-25">
                                <h3 class="tx-white"><?php echo $total; ?></h3>
                                <p class="tx-white mg-b-0">Total de productos</p>
                            </div>
                        </div>
                    </div>

                </div>


                <!-- GRAFICO DE PRODUCTOS -->
                <div class="row row-sm mg-t-20">
                    <div class="col-12 col-md-10 col-lg-8 col-xl-6 mx-auto">
                        <div class="card shadow-base">

                            <div class="card-header">
                                <h6 class="card-title">Estado de los productos</h6>
                            </div>

                            <div class="card-body text-center">

                                <?php
                                if ($total > 0) {

                                    $porcentajeActivos = ($activos / $total) * 100;
                                    $porcentajeInactivos = 100 - $porcentajeActivos;

                                    $estiloGrafico = "
                        width: 210px;
                        height: 210px;
                        border-radius: 50%;
                        margin: 10px auto;
                        background: conic-gradient(
                            #23BF08 0% {$porcentajeActivos}%,
                            #DC3545 {$porcentajeActivos}% 100%
                        );
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    ";
                                ?>

                                    <div style="<?php echo $estiloGrafico; ?>">

                                        <div style="
                            width: 145px;
                            height: 145px;
                            border-radius: 50%;
                            background: white;
                            display: flex;
                            flex-direction: column;
                            align-items: center;
                            justify-content: center;
                        ">
                                            <h3><?php echo $total; ?></h3>
                                            <small>Total productos</small>
                                        </div>

                                    </div>

                                    <div class="mg-t-20">

                                        <span class="tx-success mg-r-20">
                                            ● Activos: <?php echo $activos; ?>
                                            (<?php echo round($porcentajeActivos, 1); ?>%)
                                        </span>

                                        <span class="tx-danger">
                                            ● Inactivos: <?php echo $inactivos; ?>
                                            (<?php echo round($porcentajeInactivos, 1); ?>%)
                                        </span>

                                    </div>

                                <?php } else { ?>

                                    <p class="text-muted">
                                        No hay productos registrados.
                                    </p>

                                <?php } ?>

                            </div>
                        </div>
                    </div>
                </div>



            </div>

        <?php } ?>


        <?php if ($vista === 'Productos') { ?>

            <!-- ENCABEZADO DE PRODUCTOS -->
            <div class="br-pageheader pd-y-15 pd-l-20">
                <nav class="breadcrumb pd-0 mg-0 tx-12">
                    <a class="breadcrumb-item" href="index.php?view=Home">
                        Sistema de Ventas
                    </a>
                    <span class="breadcrumb-item active">Productos</span>
                </nav>
            </div>

            <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
                <h4 class="tx-gray-800 mg-b-5">Página de Productos</h4>
                <p class="mg-b-0">Administración de productos del sistema</p>
            </div>

            <!-- TABLA DE PRODUCTOS -->
            <div class="br-pagebody">
                <div class="br-section-wrapper">

                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">
                        Mantenimiento de Productos
                    </h6>

                    <button id="btnNuevo" class="btn btn-indigo btn-block mg-b-10">
                        Nuevo Registro
                    </button>

                    <div class="table-wrapper">
                        <table id="producto_data" class="table display responsive nowrap">
                            <thead>
                                <tr>
                                    <th class="wd-15p">Nombre del Producto</th>
                                    <th class="wd-15p">Editar</th>
                                    <th class="wd-20p">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                </div>
            </div>

            <!-- MODAL DE PRODUCTOS -->
            <?php require_once(__DIR__ . '/view/MntProducto/modalmantenimiento.php'); ?>

        <?php } ?>

        <?php if ($vista === 'Usuarios') { ?>

            <div class="br-pageheader pd-y-15 pd-l-20">
                <nav class="breadcrumb pd-0 mg-0 tx-12">
                    <a class="breadcrumb-item" href="index.php">
                        Sistema de Ventas
                    </a>
                    <span class="breadcrumb-item active">
                        Usuarios
                    </span>
                </nav>
            </div>

            <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">
                <h4 class="tx-gray-800 mg-b-5">
                    Página de Usuarios
                </h4>

                <p class="mg-b-0">
                    Administración de usuarios del sistema.
                </p>
            </div>

            <div class="br-pagebody">
                <div class="br-section-wrapper">

                    <h6 class="tx-gray-800 tx-uppercase tx-bold tx-14 mg-b-10">
                        Listado de Usuarios
                    </h6>

                    <button
                        id="btnNuevo"
                        class="btn btn-indigo btn-block mg-b-10"
                        type="button">
                        Nuevo Registro
                    </button>

                    <div class="table-wrapper">
                        <table id="usuario_data" class="table display responsive nowrap">
                            <thead>
                                <tr>
                                    <th class="wd-30p">Nombre</th>
                                    <th class="wd-30p">Nombre de sesión</th>
                                    <th class="wd-15p">Editar</th>
                                    <th class="wd-15p">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>

                </div>
            </div>

            <?php require_once(__DIR__ . '/view/MntUsuario/modalmantenimiento.php'); ?>

        <?php } ?>



    </div>

    <!-- JS de BRACKET -->

    <!-- JavaScript -->
    <script src="public/lib/jquery/jquery.js"></script>
    <script src="public/lib/popper.js/popper.js"></script>
    <script src="public/lib/bootstrap/bootstrap.js"></script>
    <script src="public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
    <script src="public/lib/moment/moment.js"></script>
    <script src="public/lib/jquery-ui/jquery-ui.js"></script>
    <script src="public/lib/jquery-switchbutton/jquery.switchButton.js"></script>
    <script src="public/lib/peity/jquery.peity.js"></script>

    <script src="public/lib/datatables/jquery.dataTables.js"></script>
    <script src="public/lib/datatables-responsive/dataTables.responsive.js"></script>

    <!-- Bracket -->
    <script src="public/js/bracket.js"></script>



    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

    <?php if ($vista === 'Productos') { ?>
        <script src="view/MntProducto/mntproducto.js"></script>
    <?php } ?>

    <?php if ($vista === 'Usuarios') { ?>
        <script src="view/MntUsuario/mntusuario.js"></script>
    <?php } ?>
</body>


</html>