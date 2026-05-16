<?php

session_start();

include("conexion.php");

// Verificar sesión
if (!isset($_SESSION["usuario"])) {

    header("Location: login.php");
    exit();

}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $actual = trim($_POST["actual"]);
    $nueva = trim($_POST["nueva"]);
    $confirmar = trim($_POST["confirmar"]);

    // Validar campos vacíos
    if (
        empty($actual) ||
        empty($nueva) ||
        empty($confirmar)
    ) {

        $mensaje = "Todos los campos son obligatorios";

    }

    // Verificar coincidencia
    elseif ($nueva != $confirmar) {

        $mensaje = "Las nuevas contraseñas no coinciden";

    }
    elseif (strlen($nueva) < 10) {

        $mensaje = "La nueva contraseña debe tener mínimo 10 caracteres";

    }

    elseif (!preg_match('/[\W]/', $nueva)) {

        $mensaje = "La nueva contraseña debe incluir un carácter especial";

    }

    else {

        // Obtener usuario actual
        $correo = $_SESSION["usuario"];

        $sql = "SELECT * FROM usuarios
        WHERE correo='$correo'";

        $resultado = $conn->query($sql);

        $usuario = $resultado->fetch_assoc();

        // Verificar contraseña actual
        if (password_verify($actual, $usuario["password"])) {

            // Encriptar nueva contraseña
            $hash = password_hash($nueva, PASSWORD_DEFAULT);

            // Actualizar contraseña
            $sqlUpdate = "UPDATE usuarios
            SET password='$hash'
            WHERE correo='$correo'";

            if ($conn->query($sqlUpdate)) {

                $mensaje = "Contraseña actualizada correctamente";

            }

            else {

                $mensaje = "Error al actualizar contraseña";

            }

        }

        else {

            $mensaje = "La contraseña actual es incorrecta";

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

    <title>Cambiar Contraseña - Universidad Virtual</title>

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
                rgba(15, 23, 42, 0.88),
                rgba(30, 64, 175, 0.92)
            ),

            url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070');

            background-size: cover;
            background-position: center;
            background-attachment: fixed;

            font-family: 'Segoe UI', sans-serif;

        }

        .navbar {

            background: rgba(0,0,0,0.45);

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

            padding: 40px 20px;

        }

        .password-card {

            width: 100%;
            max-width: 550px;

            background: rgba(255,255,255,0.12);

            backdrop-filter: blur(15px);

            border-radius: 30px;

            border: 1px solid rgba(255,255,255,0.2);

            overflow: hidden;

            box-shadow: 0 10px 40px rgba(0,0,0,0.4);

            color: white;

        }

        .password-header {

            text-align: center;

            padding: 40px;

            background: linear-gradient(
                135deg,
                rgba(37,99,235,0.9),
                rgba(30,64,175,0.9)
            );

        }

        .password-header i {

            font-size: 80px;

            margin-bottom: 15px;

        }

        .password-header h2 {

            font-weight: bold;

        }

        .card-body {

            padding: 40px;

        }

        .form-label {

            font-weight: 600;

            margin-bottom: 10px;

        }

        .form-control {

            background: rgba(255,255,255,0.10);

            border: 1px solid rgba(255,255,255,0.2);

            border-radius: 14px;

            padding: 14px;

            color: white;

        }

        .form-control::placeholder {

            color: rgba(255,255,255,0.7);

        }

        .form-control:focus {

            background: rgba(255,255,255,0.15);

            color: white;

            border-color: #60a5fa;

            box-shadow: none;

        }

        .btn-custom {

            border: none;

            border-radius: 14px;

            padding: 14px;

            font-weight: bold;

            transition: 0.3s;

        }

        .btn-primary {

            background: linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );

        }

        .btn-primary:hover {

            transform: translateY(-3px);

            background: linear-gradient(
                135deg,
                #1d4ed8,
                #1e40af
            );

        }

        .btn-secondary:hover {

            transform: translateY(-3px);

        }

        .alert {

            border-radius: 14px;

            border: none;

        }

        .security-box {

            background: rgba(255,255,255,0.08);

            border-radius: 18px;

            padding: 20px;

            margin-top: 25px;

        }

        .security-box h5 {

            margin-bottom: 15px;

        }

        .security-box ul {

            padding-left: 18px;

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

            background: rgba(0,0,0,0.45);

            backdrop-filter: blur(10px);

            color: white;

            text-align: center;

            padding: 25px;

        }

        .whatsapp-btn {

            position: fixed;

            bottom: 25px;

            right: 25px;

            width: 65px;

            height: 65px;

            background: #25d366;

            border-radius: 50%;

            display: flex;

            justify-content: center;

            align-items: center;

            color: white;

            font-size: 35px;

            text-decoration: none;

            box-shadow: 0 5px 20px rgba(0,0,0,0.4);

            z-index: 1000;

        }

        @media(max-width: 768px) {

            .card-body {

                padding: 25px;

            }

            .password-header {

                padding: 30px;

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

            <div class="text-white">

                <i class="bi bi-person-circle"></i>

                <?php echo $_SESSION["nombre"]; ?>

            </div>

        </div>

    </nav>

    <!-- Contenido -->

    <div class="main-container">

        <div class="password-card">

            <!-- Encabezado -->

            <div class="password-header">

                <i class="bi bi-shield-lock-fill"></i>

                <h2>
                    Cambiar Contraseña
                </h2>

                <p class="mb-0">

                    Proteja su cuenta institucional

                </p>

            </div>

            <!-- Formulario -->

            <div class="card-body">

                <form method="POST">

                    <div class="mb-3">

                        <label class="form-label">

                            <i class="bi bi-lock-fill"></i>
                            Contraseña Actual

                        </label>

                        <input
                            type="password"
                            name="actual"
                            class="form-control"
                            placeholder="Ingrese su contraseña actual"
                        >

                    </div>

                    <div class="mb-3">

                        <label class="form-label">

                            <i class="bi bi-key-fill"></i>
                            Nueva Contraseña

                        </label>

                        <input
                            type="password"
                            name="nueva"
                            class="form-control"
                            placeholder="Ingrese la nueva contraseña"
                        >

                    </div>

                    <div class="mb-4">

                        <label class="form-label">

                            <i class="bi bi-shield-check"></i>
                            Confirmar Contraseña

                        </label>

                        <input
                            type="password"
                            name="confirmar"
                            class="form-control"
                            placeholder="Confirme la nueva contraseña"
                        >

                    </div>

                    <button
                        type="submit"
                        class="btn btn-primary w-100 btn-custom"
                    >

                        <i class="bi bi-arrow-repeat"></i>
                        Actualizar Contraseña

                    </button>

                </form>

                <!-- Mensaje -->

                <?php if (!empty($mensaje)) { ?>

                    <div class="alert alert-warning text-center mt-4">

                        <?php echo $mensaje; ?>

                    </div>

                <?php } ?>

                <!-- Caja Seguridad -->

                <div class="security-box">

                    <h5>

                        <i class="bi bi-shield-check"></i>
                        Recomendaciones de Seguridad

                    </h5>

                    <ul>

                        <li>Use una contraseña segura y difícil.</li>

                        <li>No comparta su contraseña.</li>

                        <li>Combine letras, números y símbolos.</li>

                        <li>Actualice su contraseña periódicamente.</li>

                    </ul>

                </div>

                <!-- Botón -->

                <div class="text-center mt-4">

                    <a href="perfil.php"
                       class="btn btn-secondary btn-custom">

                        <i class="bi bi-arrow-left-circle-fill"></i>
                        Volver al Perfil

                    </a>

                </div>

                <!-- Redes -->

                <div class="social-icons text-center mt-4">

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
            Plataforma Académica Institucional

        </p>

        <p class="mb-0">

            Seguridad • Tecnología • Educación

        </p>

    </div>

    <!-- WhatsApp -->

    <a href="https://wa.me/593999999999"
       target="_blank"
       class="whatsapp-btn">

        <i class="bi bi-whatsapp"></i>

    </a>

</body>

</html>