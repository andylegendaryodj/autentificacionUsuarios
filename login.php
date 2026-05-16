<?php

session_start();

include("conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST["correo"]);
    $password = trim($_POST["password"]);

    // Validar campos vacíos
    if (empty($correo) || empty($password)) {

        $mensaje = "Todos los campos son obligatorios";

    }

    else {

        // Buscar usuario por correo
        $sql = "SELECT * FROM usuarios WHERE correo='$correo'";

        $resultado = $conn->query($sql);

        // Verificar si existe el usuario
        if ($resultado->num_rows > 0) {

            $usuario = $resultado->fetch_assoc();

            // Verificar contraseña
            if (password_verify($password, $usuario["password"])) {

                // Crear sesión
                $_SESSION["usuario"] = $usuario["correo"];
                $_SESSION["nombre"] = $usuario["nombre"];
                $_SESSION["cedula"] = $usuario["cedula"];

                // Redirigir al perfil
                header("Location: perfil.php");
                exit();

            }

            else {

                $mensaje = "Contraseña incorrecta";

            }

        }

        else {

            $mensaje = "Correo no encontrado";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - Sistema Universitario</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        * {

            margin: 0;
            padding: 0;
            box-sizing: border-box;

        }

        body {

            min-height: 100vh;

            background:
            linear-gradient(
                rgba(5, 15, 40, 0.80),
                rgba(10, 20, 50, 0.85)
            ),

            url('img/fondo.jpg');

            background-size: cover;

            background-position: center;

            background-repeat: no-repeat;

            background-attachment: fixed;

            min-height: 100vh;

        }

        .navbar {

            background: rgba(0, 0, 0, 0.45);

            backdrop-filter: blur(10px);
        }

        .navbar-brand {

            font-size: 24px;
            letter-spacing: 1px;

        }

        .main-container {

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 30px;

        }

        .login-container {

            width: 100%;
            max-width: 1200px;

            display: grid;

            grid-template-columns: 1fr 480px;

            gap: 40px;

            align-items: center;

        }

        .welcome-section {

            color: white;

        }

        .welcome-section h1 {

            font-size: 55px;

            font-weight: bold;

            margin-bottom: 20px;

        }

        .welcome-section p {

            font-size: 20px;

            opacity: 0.9;

            line-height: 1.7;

        }

        .info-cards {

            display: flex;

            gap: 20px;

            margin-top: 35px;

            flex-wrap: wrap;

        }

        .mini-card {

            background: rgba(255,255,255,0.12);

            backdrop-filter: blur(10px);

            border-radius: 20px;

            padding: 20px;

            color: white;

            width: 180px;

            transition: 0.3s;

        }

        .mini-card:hover {

            transform: translateY(-5px);

            background: rgba(255,255,255,0.18);

        }

        .mini-card i {

            font-size: 35px;

            margin-bottom: 10px;

        }

        .login-card {

            background: rgba(255,255,255,0.12);

            backdrop-filter: blur(15px);

            border-radius: 30px;

            padding: 40px;

            border: 1px solid rgba(255,255,255,0.2);

            box-shadow: 0 10px 40px rgba(0,0,0,0.4);

            color: white;

        }

        .login-icon {

            font-size: 75px;

            color: #60a5fa;

        }

        .form-control {

            background: rgba(255,255,255,0.12);

            border: 1px solid rgba(255,255,255,0.2);

            color: white;

            border-radius: 14px;

            padding: 14px;

        }

        .form-control::placeholder {

            color: rgba(255,255,255,0.7);

        }

        .form-control:focus {

            background: rgba(255,255,255,0.18);

            color: white;

            box-shadow: none;

            border-color: #60a5fa;

        }

        .btn-login {

            background: linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );

            border: none;

            border-radius: 14px;

            padding: 14px;

            font-weight: bold;

            transition: 0.3s;

        }

        .btn-login:hover {

            transform: translateY(-3px);

            background: linear-gradient(
                135deg,
                #1d4ed8,
                #1e40af
            );

        }

        .social-icons a {

            color: white;

            font-size: 22px;

            margin: 0 10px;

            transition: 0.3s;

        }

        .social-icons a:hover {

            color: #60a5fa;

        }

        .footer {

            background: rgba(0,0,0,0.4);

            backdrop-filter: blur(10px);

            color: white;

            padding: 25px;

            text-align: center;

        }

        .whatsapp-btn {

            position: fixed;

            bottom: 25px;

            right: 25px;

            background: #25d366;

            color: white;

            width: 65px;

            height: 65px;

            border-radius: 50%;

            display: flex;

            justify-content: center;

            align-items: center;

            font-size: 35px;

            text-decoration: none;

            box-shadow: 0 5px 20px rgba(0,0,0,0.4);

            z-index: 1000;

        }

        @media(max-width: 992px) {

            .login-container {

                grid-template-columns: 1fr;

            }

            .welcome-section {

                text-align: center;

            }

            .welcome-section h1 {

                font-size: 40px;

            }

        }

    </style>

</head>

<body>

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg navbar-dark">

        <div class="container">

            <a class="navbar-brand fw-bold" href="#">

                <i class="bi bi-mortarboard-fill"></i>
                Universidad Virtual

            </a>

        </div>

    </nav>

    <!-- Contenido -->

    <div class="main-container">

        <div class="login-container">

            <!-- Panel Izquierdo -->

            <div class="welcome-section">

                <h1>
                    Plataforma Académica Institucional
                </h1>

                <p>
                    Bienvenido al sistema universitario virtual.
                    Accede a tu cuenta académica para gestionar
                    información estudiantil, perfil institucional
                    y servicios universitarios.
                </p>

                <div class="info-cards">

                    <div class="mini-card">

                        <i class="bi bi-shield-check"></i>

                        <h5>Seguridad</h5>

                        <p>
                            Acceso protegido y seguro
                        </p>

                    </div>

                    <div class="mini-card">

                        <i class="bi bi-laptop"></i>

                        <h5>Virtual</h5>

                        <p>
                            Plataforma disponible 24/7
                        </p>

                    </div>

                    <div class="mini-card">

                        <i class="bi bi-people"></i>

                        <h5>Comunidad</h5>

                        <p>
                            Miles de estudiantes conectados
                        </p>

                    </div>

                </div>

            </div>

            <!-- Login -->

            <div class="login-card text-center">

                <i class="bi bi-person-circle login-icon"></i>

                <h2 class="mt-3 mb-2">
                    Iniciar Sesión
                </h2>

                <p class="mb-4 text-light">
                    Accede con tus credenciales institucionales
                </p>

                <form method="POST">

                    <div class="mb-3 text-start">

                        <label class="form-label">

                            <i class="bi bi-envelope-fill"></i>
                            Correo Electrónico

                        </label>

                        <input
                            type="email"
                            name="correo"
                            class="form-control"
                            placeholder="Ingrese su correo"
                        >

                    </div>

                    <div class="mb-4 text-start">

                        <label class="form-label">

                            <i class="bi bi-lock-fill"></i>
                            Contraseña

                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Ingrese su contraseña"
                        >

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100 btn-login"
                    >

                        <i class="bi bi-box-arrow-in-right"></i>
                        Ingresar al Sistema

                    </button>

                </form>

                <?php if (!empty($mensaje)) { ?>

                    <div class="alert alert-danger mt-4">

                        <?php echo $mensaje; ?>

                    </div>

                <?php } ?>

                <div class="mt-4">

                    <p>
                        ¿No tienes cuenta?
                    </p>

                    <a href="registro.php"
                       class="text-info text-decoration-none fw-bold">

                        Crear Cuenta

                    </a>

                </div>

                <!-- Redes -->

                <div class="social-icons mt-4">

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

    </div>

    <!-- Footer -->

    <div class="footer">

        <p class="mb-2">

            © 2026 Universidad Virtual |
            Plataforma Académica 

        </p>

        <p class="mb-0">

            Quito - Ecuador

        </p>

    </div>

    <!-- WhatsApp -->

    <a href="https://wa.me/593999999999"
       class="whatsapp-btn"
       target="_blank">

        <i class="bi bi-whatsapp"></i>

    </a>

</body>

</html>