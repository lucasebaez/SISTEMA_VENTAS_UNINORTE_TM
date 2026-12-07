<?php

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (isset($_SESSION['usu_id'])) {
  header("Location: ../../index.php");
  exit();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Twitter -->
  <meta name="twitter:site" content="@themepixels">
  <meta name="twitter:creator" content="@themepixels">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Bracket">
  <meta name="twitter:description" content="Premium Quality and Responsive UI for Dashboard.">
  <meta name="twitter:image" content="http://themepixels.me/bracket/img/bracket-social.png">

  <!-- Facebook -->
  <meta property="og:url" content="http://themepixels.me/bracket">
  <meta property="og:title" content="Bracket">
  <meta property="og:description" content="Premium Quality and Responsive UI for Dashboard.">

  <meta property="og:image" content="http://themepixels.me/bracket/img/bracket-social.png">
  <meta property="og:image:secure_url" content="http://themepixels.me/bracket/img/bracket-social.png">
  <meta property="og:image:type" content="image/png">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="600">

  <!-- Meta -->
  <meta name="description" content="Premium Quality and Responsive UI for Dashboard.">
  <meta name="author" content="ThemePixels">

  <title>Bracket Responsive Bootstrap 4 Admin Template</title>

  <!-- vendor css -->
  <link href="../../public/lib/font-awesome/css/font-awesome.css" rel="stylesheet">
  <link href="../../public/lib/Ionicons/css/ionicons.css" rel="stylesheet">

  <!-- Bracket CSS -->
  <link rel="stylesheet" href="../../public/css/bracket.css">
  <link rel="stylesheet" href="../../public/css/personalizado.css">
</head>

<body class="login-page">
  <!-- ENCABEZADO -->
  <header class="login-header">
    <div class="login-brand">
      <span>[</span> LB STORE <span>]</span>
    </div>

    <div class="login-header-text">
      <i class="fa fa-shopping-cart" style="font-size: 28px;"></i>
    </div>
  </header>
  <div class="d-flex align-items-center justify-content-center bg-br-primary ht-100v">

    <div class="login-wrapper wd-300 wd-xs-350 pd-25 pd-xs-40 bg-white rounded shadow-base">
      <div class="signin-logo tx-center tx-28 tx-bold tx-inverse"><span class="tx-normal"></span>Sistema de Ventas<span class="tx-normal"></span></div>
      <div class="tx-center mg-b-60">Iniciar Sesión</div>

      <form id="login_form">

        <div class="form-group">
          <label>Nombre de usuario</label>
          <input
            type="text"
            class="form-control"
            id="usu_sesion"
            name="usu_sesion"
            placeholder="Ingrese su nombre de usuario"
            required>
        </div>

        <div class="form-group">
          <label>Contraseña</label>
          <input
            type="password"
            class="form-control"
            id="usu_clave"
            name="usu_clave"
            placeholder="Ingrese su contraseña"
            required>
        </div>

        <button type="submit" class="btn btn-info btn-block">
          Ingresar
        </button>
        <div id="login_mensaje" class="mg-t-20"></div>
      </form>
    </div><!-- login-wrapper -->


  </div><!-- d-flex -->

  <!-- PIE DE PAGINA -->
  <footer class="login-footer text-align-center">
    © 2026 LB STORE | Sistema de Ventas
  </footer>

  <script src="../../public/lib/jquery/jquery.js"></script>
  <script src="../../public/lib/popper.js/popper.js"></script>
  <script src="../../public/lib/bootstrap/bootstrap.js"></script>
  <script src="login.js"></script>

</body>

</html>