<?php

include("conexion.php");

session_start();

// Generar captcha aleatorio
$caracteres = "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789@#$%";

// Generar captcha solo una vez
if (!isset($_SESSION["captcha"])) {

    $_SESSION["captcha"] = substr(
        str_shuffle($caracteres),
        0,
        6
    );

}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $cedula = trim($_POST["cedula"]);
    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $password = trim($_POST["password"]);
    $confirmar = trim($_POST["confirmar"]);
    $captcha = trim($_POST["captcha"]);

    // Validar campos vacíos
    if (
        empty($cedula) ||
        empty($nombre) ||
        empty($correo) ||
        empty($password) ||
        empty($confirmar) ||
        empty($captcha)
    ) {

        $mensaje = "Todos los campos son obligatorios";

    }

    // Validar cédula
    elseif (!preg_match('/^[0-9]{10}$/', $cedula)) {

        $mensaje = "La cédula debe tener exactamente 10 números";

    }

    // Validar captcha
    elseif ($captcha != $_SESSION["captcha"]) {

        $mensaje = "Captcha incorrecto";

    }

    // Validar correo
    elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Formato de correo inválido";

    }

    // Confirmar contraseña
    elseif ($password != $confirmar) {

        $mensaje = "Las contraseñas no coinciden";

    }

    // Contraseña mínima
    elseif (strlen($password) < 10) {

        $mensaje = "La contraseña debe tener mínimo 10 caracteres";

    }

    // Caracter especial
    elseif (!preg_match('/[\W]/', $password)) {

        $mensaje = "La contraseña debe incluir un carácter especial";

    }

    else {

        // Obtener dominio
        $dominio = substr(strrchr($correo, "@"), 1);

        // Dominios permitidos
        $dominiosPermitidos = [
            "gmail.com",
            "hotmail.com",
            "outlook.com",
            "yahoo.com",
            "yahoo.es"
        ];

        // Validar dominio
        if (!in_array($dominio, $dominiosPermitidos)) {

            $mensaje = "Dominio de correo no permitido";

        }

        // Verificar dominio real
        elseif (!checkdnsrr($dominio, "MX")) {

            $mensaje = "El dominio del correo no existe";

        }

        else {

            // Verificar correo repetido
            $sqlCorreo = "SELECT * FROM usuarios WHERE correo='$correo'";
            $resultadoCorreo = $conn->query($sqlCorreo);

            // Verificar cédula repetida
            $sqlCedula = "SELECT * FROM usuarios WHERE cedula='$cedula'";
            $resultadoCedula = $conn->query($sqlCedula);

            if ($resultadoCorreo->num_rows > 0) {

                $mensaje = "El correo ya está registrado";

            }

            elseif ($resultadoCedula->num_rows > 0) {

                $mensaje = "La cédula ya está registrada";

            }

            else {

                // Encriptar contraseña
                $hash = password_hash($password, PASSWORD_DEFAULT);

                // Insertar usuario
                $sql = "INSERT INTO usuarios
                (cedula, nombre, correo, password)
                VALUES
                ('$cedula', '$nombre', '$correo', '$hash')";

                if ($conn->query($sql)) {

                    $mensaje = "Usuario registrado correctamente";

                    // Generar nuevo captcha
                    $_SESSION["captcha"] = substr(
                        str_shuffle($caracteres),
                        0,
                        6
                    );

                }

                else {

                    $mensaje = "Error al registrar usuario";

                }

            }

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

    <title>Registro - Sistema Universitario</title>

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

            background: rgba(15, 23, 42, 0.92) !important;

            backdrop-filter: blur(10px);
        }

        .register-card {

            border: none;

            border-radius: 30px;

            overflow: hidden;

            background: rgba(255,255,255,0.97);

            transition: 0.4s;
        }

        .register-card:hover {

            transform: translateY(-4px);

            box-shadow: 0 20px 45px rgba(0,0,0,0.30);
        }

        .register-header {

            background:
            linear-gradient(
                135deg,
                #0f172a,
                #2563eb
            );

            color: white;

            padding: 40px;
        }

        .register-header i {

            font-size: 75px;
        }

        .form-control {

            border-radius: 14px;

            padding: 14px;
        }

        .btn-register {

            border-radius: 14px;

            padding: 14px;

            font-weight: 600;

            background:
            linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );

            border: none;

            transition: 0.3s;
        }

        .btn-register:hover {

            transform: translateY(-2px);
        }

        .institutional-box {

            background: rgba(255,255,255,0.12);

            border-radius: 20px;

            padding: 25px;

            color: white;
        }

        .social-icons a {

            color: white;

            font-size: 24px;

            margin-right: 15px;

            transition: 0.3s;
        }

        .social-icons a:hover {

            color: #93c5fd;

            transform: scale(1.1);
        }

        footer {

            background: rgba(15, 23, 42, 0.95);

            color: white;

            padding: 25px 0;

            margin-top: 40px;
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

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 30px;

            text-decoration: none;

            box-shadow: 0 5px 15px rgba(0,0,0,0.30);

            transition: 0.3s;
        }

        .whatsapp-float:hover {

            transform: scale(1.1);

            color: white;
        }

        .captcha-box {

            background: #0f172a;

            color: #fff;

            font-size: 28px;

            letter-spacing: 6px;

            text-align: center;

            padding: 12px;

            border-radius: 12px;

            user-select: none;

            font-weight: bold;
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

        </div>

    </nav>

    <!-- Contenido -->

    <div class="container py-5">

        <div class="row align-items-center">

            <!-- Información -->

            <div class="col-lg-6 mb-5">

                <div class="institutional-box shadow-lg">

                    <h1 class="fw-bold mb-4">

                        Plataforma Académica Institucional

                    </h1>

                    <p>

                        Sistema moderno y seguro para la
                        gestión de estudiantes y usuarios.

                    </p>

                    <div class="mt-4">

                        <p>
                            <i class="bi bi-check-circle-fill text-success"></i>
                            Registro seguro de usuarios
                        </p>

                        <p>
                            <i class="bi bi-check-circle-fill text-success"></i>
                            Protección avanzada de cuentas
                        </p>

                        <p>
                            <i class="bi bi-check-circle-fill text-success"></i>
                            Contraseñas cifradas con hash
                        </p>

                    </div>

                </div>

            </div>

            <!-- Formulario -->

            <div class="col-lg-6">

                <div class="card register-card shadow-lg">

                    <div class="register-header text-center">

                        <i class="bi bi-person-plus-fill"></i>

                        <h2 class="mt-3">
                            Registro de Usuario
                        </h2>

                        <p class="mb-0">

                            Acceso a la plataforma institucional

                        </p>

                    </div>

                    <div class="card-body p-4 p-lg-5">

                        <form method="POST">

                            <!-- Cédula -->

                            <div class="mb-3">

                                <label class="form-label fw-semibold">

                                    <i class="bi bi-person-vcard-fill"></i>
                                    Cédula

                                </label>

                                <input
                                    type="text"
                                    name="cedula"
                                    class="form-control"
                                    placeholder="Ingrese su cédula"
                                    maxlength="10"
                                >

                            </div>

                            <!-- Nombre -->

                            <div class="mb-3">

                                <label class="form-label fw-semibold">

                                    <i class="bi bi-person-fill"></i>
                                    Nombre Completo

                                </label>

                                <input
                                    type="text"
                                    name="nombre"
                                    class="form-control"
                                    placeholder="Ingrese su nombre"
                                >

                            </div>

                            <!-- Correo -->

                            <div class="mb-3">

                                <label class="form-label fw-semibold">

                                    <i class="bi bi-envelope-fill"></i>
                                    Correo Electrónico

                                </label>

                                <input
                                    type="email"
                                    name="correo"
                                    class="form-control"
                                    placeholder="ejemplo@gmail.com"
                                >

                            </div>

                            <!-- Contraseña -->

                            <div class="mb-3">

                                <label class="form-label fw-semibold">

                                    <i class="bi bi-lock-fill"></i>
                                    Contraseña

                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="Mínimo 10 caracteres y un símbolo"
                                >

                            </div>

                            <!-- Confirmar -->

                            <div class="mb-3">

                                <label class="form-label fw-semibold">

                                    <i class="bi bi-shield-lock-fill"></i>
                                    Confirmar Contraseña

                                </label>

                                <input
                                    type="password"
                                    name="confirmar"
                                    class="form-control"
                                    placeholder="Repita la contraseña"
                                >

                            </div>

                            <!-- Captcha -->

                            <div class="mb-4">

                                <label class="form-label fw-semibold">

                                    <i class="bi bi-robot"></i>
                                    Captcha de Seguridad

                                </label>

                                <div class="captcha-box mb-3">

                                    <?php echo $_SESSION["captcha"]; ?>

                                </div>

                                <input
                                    type="text"
                                    name="captcha"
                                    class="form-control"
                                    placeholder="Ingrese el captcha"
                                >

                            </div>

                            <!-- Botón -->

                            <button
                                type="submit"
                                class="btn btn-primary w-100 btn-register"
                            >

                                <i class="bi bi-person-check-fill"></i>
                                Registrarse

                            </button>

                        </form>

                        <!-- Mensajes -->

                        <?php if (!empty($mensaje)) { ?>

                            <div class="alert alert-warning text-center mt-4">

                                <?php echo $mensaje; ?>

                            </div>

                        <?php } ?>

                        <!-- Login -->

                        <div class="text-center mt-4">

                            <p class="mb-1">

                                ¿Ya tienes cuenta?

                            </p>

                            <a href="login.php"
                               class="fw-bold text-decoration-none">

                                Iniciar Sesión

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Footer -->

    <footer>

        <div class="container text-center">

            © 2026 Sistema Universitario |
            Plataforma Académica

        </div>

    </footer>

    <!-- WhatsApp -->

    <a href="https://wa.me/593999999999"
       class="whatsapp-float"
       target="_blank">

        <i class="bi bi-whatsapp"></i>

    </a>

    <!-- Bootstrap JS -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>