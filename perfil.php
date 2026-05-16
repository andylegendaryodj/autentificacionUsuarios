<?php

session_start();

include("conexion.php");

// Verificar sesión activa
if (!isset($_SESSION["usuario"])) {

    header("Location: login.php");
    exit();

}

// Obtener correo de la sesión
$correoSesion = $_SESSION["usuario"];

// Buscar datos del usuario
$sql = "SELECT * FROM usuarios WHERE correo='$correoSesion'";

$resultado = $conn->query($sql);

$usuario = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Perfil - Sistema Universitario</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        * {

            font-family: 'Poppins', sans-serif;

        }

        body {

            background:
            linear-gradient(
                rgba(8, 15, 35, 0.88),
                rgba(15, 23, 42, 0.92)
            ),

            url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1920');

            background-size: cover;
            background-position: center;
            background-attachment: fixed;

            min-height: 100vh;
        }

        .navbar {

            background: rgba(15, 23, 42, 0.92) !important;

            backdrop-filter: blur(12px);
        }

        .navbar-brand {

            font-size: 1.3rem;

            letter-spacing: 1px;
        }

        .perfil-card {

            border: none;

            border-radius: 28px;

            overflow: hidden;

            background: rgba(255,255,255,0.97);

            backdrop-filter: blur(12px);

            transition: 0.4s;
        }

        .perfil-card:hover {

            transform: translateY(-4px);

            box-shadow: 0 20px 45px rgba(0,0,0,0.35);
        }

        .perfil-header {

            background:
            linear-gradient(
                135deg,
                #0f172a,
                #2563eb
            );

            color: white;

            padding: 45px 30px;

            position: relative;
        }

        .perfil-header::before {

            content: "";

            position: absolute;

            width: 220px;
            height: 220px;

            background: rgba(255,255,255,0.08);

            border-radius: 50%;

            top: -70px;
            right: -70px;
        }

        .perfil-header i {

            font-size: 85px;
        }

        .dashboard-box {

            background: rgba(255,255,255,0.12);

            border: 1px solid rgba(255,255,255,0.15);

            border-radius: 22px;

            padding: 22px;

            color: white;

            transition: 0.3s;
        }

        .dashboard-box:hover {

            transform: translateY(-4px);

            background: rgba(255,255,255,0.16);
        }

        .dashboard-box h5 {

            font-weight: 600;

            margin-bottom: 12px;
        }

        .info-container {

            background: #f8fafc;

            border-radius: 22px;

            padding: 30px;

            border: 1px solid #e2e8f0;
        }

        .info-title {

            color: #0f172a;

            font-weight: 700;
        }

        .custom-table {

            overflow: hidden;

            border-radius: 18px;
        }

        .custom-table table {

            margin-bottom: 0;
        }

        .custom-table th {

            background: linear-gradient(
                135deg,
                #0f172a,
                #1e3a8a
            );

            color: white;

            width: 260px;

            padding: 18px;

            border: none;

            font-weight: 600;
        }

        .custom-table td {

            background: white;

            color: #334155;

            padding: 18px;

            border-color: #e2e8f0;
        }

        .custom-table tr:hover td {

            background: #f8fafc;
        }

        .btn-custom {

            border-radius: 16px;

            padding: 15px;

            font-weight: 600;

            transition: 0.3s;

            border: none;

            color: white;
        }

        .btn-custom:hover {

            transform: translateY(-3px);

            box-shadow: 0 10px 20px rgba(0,0,0,0.20);

            color: white;
        }

        .btn-update {

            background: linear-gradient(
                135deg,
                #f59e0b,
                #f97316
            );
        }

        .btn-password {

            background: linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );
        }

        .btn-logout {

            background: linear-gradient(
                135deg,
                #dc2626,
                #b91c1c
            );
        }

        .badge-custom {

            background: linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );

            padding: 12px 20px;

            border-radius: 50px;

            font-size: 14px;
        }

        .footer {

            background: rgba(15, 23, 42, 0.96);

            color: white;

            padding: 40px 0;

            margin-top: 60px;
        }

        .footer p {

            color: #cbd5e1;
        }

        .social-icons a {

            color: white;

            font-size: 22px;

            margin-right: 15px;

            transition: 0.3s;
        }

        .social-icons a:hover {

            color: #60a5fa;

            transform: scale(1.1);
        }

        .whatsapp-float {

            position: fixed;

            width: 60px;
            height: 60px;

            bottom: 25px;
            right: 25px;

            background: #25d366;

            color: white;

            border-radius: 50%;

            text-align: center;

            font-size: 30px;

            box-shadow: 0 5px 15px rgba(0,0,0,0.30);

            z-index: 999;

            display: flex;

            align-items: center;

            justify-content: center;

            text-decoration: none;

            transition: 0.3s;
        }

        .whatsapp-float:hover {

            transform: scale(1.1);

            color: white;
        }

    </style>

</head>

<body>

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg navbar-dark shadow-lg">

        <div class="container">

            <a class="navbar-brand fw-bold" href="#">

                <i class="bi bi-mortarboard-fill"></i>
                Universidad Virtual

            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#menu">

                <span class="navbar-toggler-icon"></span>

            </button>

            <div class="collapse navbar-collapse"
                 id="menu">

                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <li class="nav-item text-white">

                        <i class="bi bi-person-circle"></i>

                        <?php echo $usuario['nombre']; ?>

                    </li>

                </ul>

            </div>

        </div>

    </nav>

    <!-- Dashboard -->

    <div class="container py-5">

        <div class="row mb-4">

            <div class="col-lg-4 mb-3">

                <div class="dashboard-box shadow-lg">

                    <h5>

                        <i class="bi bi-person-check-fill"></i>
                        Usuario Activo

                    </h5>

                    <p class="mb-0">

                        Acceso autorizado al sistema académico institucional.

                    </p>

                </div>

            </div>

            <div class="col-lg-4 mb-3">

                <div class="dashboard-box shadow-lg">

                    <h5>

                        <i class="bi bi-shield-lock-fill"></i>
                        Seguridad Académica

                    </h5>

                    <p class="mb-0">

                        Protección segura de información estudiantil y credenciales.

                    </p>

                </div>

            </div>

            <div class="col-lg-4 mb-3">

                <div class="dashboard-box shadow-lg">

                    <h5>

                        <i class="bi bi-database-fill-check"></i>
                        Gestión de Datos

                    </h5>

                    <p class="mb-0">

                        Administración segura de registros institucionales.

                    </p>

                </div>

            </div>

        </div>

        <!-- Card Principal -->

        <div class="card perfil-card shadow-lg">

            <!-- Header -->

            <div class="perfil-header text-center">

                <i class="bi bi-person-badge-fill"></i>

                <h2 class="mt-3 fw-bold">

                    Bienvenido
                    <?php echo $usuario['nombre']; ?>

                </h2>

                <p class="mb-0">

                    Panel Privado Institucional

                </p>

            </div>

            <!-- Información -->

            <div class="card-body p-4 p-lg-5">

                <div class="info-container shadow-sm">

                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

                        <h3 class="info-title">

                            <i class="bi bi-person-lines-fill"></i>
                            Información Personal

                        </h3>

                        <span class="badge badge-custom">

                            Usuario Verificado

                        </span>

                    </div>

                    <div class="table-responsive custom-table">

                        <table class="table table-hover align-middle">

                            <tr>

                                <th>

                                    <i class="bi bi-person-vcard-fill"></i>
                                    Cédula

                                </th>

                                <td>

                                    <?php echo $usuario['cedula']; ?>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    <i class="bi bi-person-fill"></i>
                                    Nombre Completo

                                </th>

                                <td>

                                    <?php echo $usuario['nombre']; ?>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    <i class="bi bi-envelope-fill"></i>
                                    Correo Electrónico

                                </th>

                                <td>

                                    <?php echo $usuario['correo']; ?>

                                </td>

                            </tr>

                            <tr>

                                <th>

                                    <i class="bi bi-calendar-event-fill"></i>
                                    Fecha de Registro

                                </th>

                                <td>

                                    <?php echo $usuario['fecha_registro']; ?>

                                </td>

                            </tr>

                        </table>

                    </div>

                    <!-- Botones -->

                    <div class="row mt-5 g-3">

                        <div class="col-md-4">

                            <a href="actualizar.php"
                               class="btn btn-custom btn-update w-100">

                                <i class="bi bi-pencil-square"></i>
                                Actualizar Perfil

                            </a>

                        </div>

                        <div class="col-md-4">

                            <a href="cambiar_password.php"
                               class="btn btn-custom btn-password w-100">

                                <i class="bi bi-shield-lock-fill"></i>
                                Cambiar Contraseña

                            </a>

                        </div>

                        <div class="col-md-4">

                            <a href="logout.php"
                               class="btn btn-custom btn-logout w-100">

                                <i class="bi bi-box-arrow-right"></i>
                                Cerrar Sesión

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Footer -->

    <footer class="footer">

        <div class="container">

            <div class="row">

                <div class="col-md-4 mb-4">

                    <h5 class="fw-bold">

                        Universidad Virtual

                    </h5>

                    <p>

                        Plataforma académica institucional moderna y segura para la gestión universitaria.

                    </p>

                </div>

                <div class="col-md-4 mb-4">

                    <h5 class="fw-bold">

                        Contacto

                    </h5>

                    <p class="mb-1">

                        <i class="bi bi-envelope-fill"></i>
                        soporte@universidad.edu

                    </p>

                    <p class="mb-1">

                        <i class="bi bi-telephone-fill"></i>
                        +593 99 999 9999

                    </p>

                    <p>

                        <i class="bi bi-geo-alt-fill"></i>
                        Quito - Ecuador

                    </p>

                </div>

                <div class="col-md-4">

                    <h5 class="fw-bold">

                        Redes Sociales

                    </h5>

                    <div class="social-icons mt-3">

                        <a href="#">
                            <i class="bi bi-facebook"></i>
                        </a>

                        <a href="#">
                            <i class="bi bi-instagram"></i>
                        </a>

                        <a href="#">
                            <i class="bi bi-youtube"></i>
                        </a>

                        <a href="#">
                            <i class="bi bi-twitter-x"></i>
                        </a>

                    </div>

                </div>

            </div>

            <hr class="border-light">

            <div class="text-center">

                © 2026 Sistema Universitario |
                Panel Institucional Seguro

            </div>

        </div>

    </footer>

    <!-- Botón WhatsApp -->

    <a href="https://wa.me/593999999999"
       target="_blank"
       class="whatsapp-float">

        <i class="bi bi-whatsapp"></i>

    </a>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>