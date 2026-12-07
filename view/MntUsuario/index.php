<?php
// Aquí posteriormente verificaremos la sesión del usuario.
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Sistema de Ventas - Usuarios</title>

  <!-- CSS -->
  <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
  <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">
  <link href="../../public/lib/perfect-scrollbar/css/perfect-scrollbar.css" rel="stylesheet">
  <link href="../../public/lib/datatables/jquery.dataTables.css" rel="stylesheet">

  <!-- BRACKET -->
  <link rel="stylesheet" href="../../public/css/bracket.css">
</head>

<body>

  <!-- PANEL IZQUIERDO -->
  <div class="br-logo">
    <a href=""><span>[</span>Ventas<span>]</span></a>
  </div>

  <div class="br-sideleft overflow-y-auto">

    <label class="sidebar-label pd-x-15 mg-t-20">
      Navegación
    </label>

    <div class="br-sideleft-menu">

      <a href="../../index.php" class="br-menu-link">
        <div class="br-menu-item">
          <i class="menu-item-icon icon ion-ios-home-outline tx-22"></i>
          <span class="menu-item-label">Dashboard</span>
        </div>
      </a>

      <a href="#" class="br-menu-link">
        <div class="br-menu-item">
          <i class="menu-item-icon icon ion-ios-filing-outline tx-24"></i>
          <span class="menu-item-label">Mantenimiento</span>
          <i class="menu-item-arrow fa fa-angle-down"></i>
        </div>
      </a>

      <ul class="br-menu-sub nav flex-column">
        <li class="nav-item">
          <a href="../MntProducto/" class="nav-link">
            Productos
          </a>
        </li>

        <li class="nav-item">
          <a href="../MntUsuario/" class="nav-link">
            Usuarios
          </a>
        </li>
      </ul>

    </div>

    <label class="sidebar-label pd-x-15 mg-t-25 mg-b-20 tx-info op-9">
      Sistema de Ventas - UniNorte
    </label>

  </div>

  <!-- PANEL SUPERIOR -->
  <div class="br-header">

    <div class="br-header-left">

      <div class="navicon-left hidden-md-down">
        <a id="btnLeftMenu" href="">
          <i class="icon ion-navicon-round"></i>
        </a>
      </div>

      <div class="navicon-left hidden-lg-up">
        <a id="btnLeftMenuMobile" href="">
          <i class="icon ion-navicon-round"></i>
        </a>
      </div>

    </div>

  </div>

  <!-- PANEL PRINCIPAL -->
  <div class="br-mainpanel">

    <div class="br-pageheader pd-y-15 pd-l-20">
      <nav class="breadcrumb pd-0 mg-0 tx-12">
        <a class="breadcrumb-item" href="../../index.php">
          Sistema de Ventas
        </a>

        <span class="breadcrumb-item active">
          Usuarios
        </span>
      </nav>
    </div>

    <div class="pd-x-20 pd-sm-x-30 pd-t-20 pd-sm-t-30">

      <h4 class="tx-gray-800 mg-b-5">
        Mantenimiento de Usuarios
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

  </div>

  <!-- MODAL -->
  <?php require_once("modalmantenimiento.php"); ?>

  <!-- JAVASCRIPT -->
  <script src="../../public/lib/jquery/jquery.js"></script>
  <script src="../../public/lib/popper.js/popper.js"></script>
  <script src="../../public/lib/bootstrap/bootstrap.js"></script>
  <script src="../../public/lib/perfect-scrollbar/js/perfect-scrollbar.jquery.js"></script>
  <script src="../../public/lib/moment/moment.js"></script>
  <script src="../../public/lib/jquery-ui/jquery-ui.js"></script>
  <script src="../../public/lib/jquery-switchbutton/jquery.switchButton.js"></script>
  <script src="../../public/lib/peity/jquery.peity.js"></script>

  <script src="../../public/lib/datatables/jquery.dataTables.js"></script>
  <script src="../../public/lib/datatables-responsive/dataTables.responsive.js"></script>

  <script src="../../public/js/bracket.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

  <!-- JS DEL MODULO -->
  <script src="mntusuario.js"></script>

</body>

</html>