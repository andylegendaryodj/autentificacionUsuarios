<?php

session_start();

include("conexion.php");

// Verificar sesión
if (!isset($_SESSION["usuario"])) {

    header("Location: login.php");
    exit();

}

$mensaje = "";

// Obtener correo actual
$correoSesion = $_SESSION["usuario"];

// CONSULTA SEGURA
$stmt = $conn->prepare(
    "SELECT * FROM usuarios WHERE correo = ?"
);

$stmt->bind_param("s", $correoSesion);

$stmt->execute();

$resultado = $stmt->get_result();

$usuario = $resultado->fetch_assoc();

// ACTUALIZAR DATOS
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $correoNuevo = trim($_POST["correo"]);

    // Validar campos vacíos
    if (empty($nombre) || empty($correoNuevo)) {

        $mensaje = "Todos los campos son obligatorios";

    }

    // Validar longitud nombre
    elseif (strlen($nombre) < 3) {

        $mensaje = "El nombre es demasiado corto";

    }

    elseif (strlen($nombre) > 50) {

        $mensaje = "El nombre es demasiado largo";

    }

    // Validar correo
    elseif (!filter_var($correoNuevo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Correo inválido";

    }

    else {

        // Obtener dominio
        $dominio = substr(
            strrchr($correoNuevo, "@"),
            1
        );

        // Dominios permitidos
        $dominiosPermitidos = [

            "gmail.com",
            "hotmail.com",
            "outlook.com",
            "yahoo.com",
            "yahoo.es"

        ];

        // Validar dominio permitido
        if (!in_array($dominio, $dominiosPermitidos)) {

            $mensaje = "Dominio no permitido";

        }

        // Verificar dominio real
        elseif (!checkdnsrr($dominio, "MX")) {

            $mensaje = "El dominio no existe";

        }

        else {

            // CONSULTA SEGURA
            $stmtVerificar = $conn->prepare(
                "SELECT * FROM usuarios
                 WHERE correo = ?
                 AND correo != ?"
            );

            $stmtVerificar->bind_param(
                "ss",
                $correoNuevo,
                $correoSesion
            );

            $stmtVerificar->execute();

            $resultadoVerificar =
            $stmtVerificar->get_result();

            if ($resultadoVerificar->num_rows > 0) {

                $mensaje = "El correo ya está en uso";

            }

            else {

                // ACTUALIZAR DATOS
                $stmtUpdate = $conn->prepare(
                    "UPDATE usuarios
                     SET nombre = ?,
                         correo = ?
                     WHERE correo = ?"
                );

                $stmtUpdate->bind_param(
                    "sss",
                    $nombre,
                    $correoNuevo,
                    $correoSesion
                );

                if ($stmtUpdate->execute()) {

                    // Actualizar sesión
                    $_SESSION["usuario"] =
                    $correoNuevo;

                    $_SESSION["nombre"] =
                    $nombre;

                    $mensaje =
                    "Datos actualizados correctamente";

                    // Refrescar datos
                    $usuario["nombre"] =
                    $nombre;

                    $usuario["correo"] =
                    $correoNuevo;

                }

                else {

                    $mensaje =
                    "Error al actualizar";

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

    <title>
        Actualizar Perfil
    </title>

    <!-- Bootstrap -->

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        * {

            margin: 0;
            padding: 0;
            box-sizing: border-box;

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

            background-blend-mode: darken;

            min-height: 100vh;

        }

        .navbar {

            background:
            rgba(15,23,42,0.90) !important;

            backdrop-filter: blur(10px);

        }

        .update-card {

            border: none;

            border-radius: 30px;

            overflow: hidden;

            background: rgba(255,255,255,0.95);

            backdrop-filter: blur(10px);

            box-shadow:
            0 10px 40px rgba(0,0,0,0.30);

        }

        .update-header {

            background:
            linear-gradient(
                135deg,
                #f59e0b,
                #f97316
            );

            color: white;

            padding: 45px 30px;

        }

        .form-control {

            border-radius: 14px;

            padding: 14px;

        }

        .btn-custom {

            border-radius: 14px;

            padding: 14px;

            font-weight: bold;

            transition: 0.3s;

        }

        .btn-custom:hover {

            transform: translateY(-3px);

        }

        .alert {

            border-radius: 14px;

        }

        footer {

            background:
            rgba(15,23,42,0.92);

            color: white;

            padding: 30px 0;

            margin-top: 50px;

        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav class="navbar navbar-dark shadow">

        <div class="container">

            <a class="navbar-brand fw-bold"
               href="#">

                <i class="bi bi-mortarboard-fill"></i>

                Universidad Virtual

            </a>

            <div class="text-white fw-semibold">

                <i class="bi bi-person-circle"></i>

                <?php
                echo htmlspecialchars(
                    $_SESSION["nombre"]
                );
                ?>

            </div>

        </div>

    </nav>

    <!-- CONTENIDO -->

    <div class="container d-flex
                justify-content-center
                align-items-center py-5"
         style="min-height:85vh;">

        <div class="card update-card"
             style="width:550px;">

            <!-- HEADER -->

            <div class="update-header text-center">

                <i class="bi bi-pencil-square"
                   style="font-size:80px;"></i>

                <h2 class="mt-3">
                    Actualizar Perfil
                </h2>

                <p class="mb-0">

                    Modifique su información

                </p>

            </div>

            <!-- FORMULARIO -->

            <div class="card-body p-4">

                <form method="POST">

                    <!-- Nombre -->

                    <div class="mb-4">

                        <label class="form-label fw-semibold">

                            <i class="bi bi-person-fill"></i>

                            Nombre Completo

                        </label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control"

                            value="<?php
                            echo htmlspecialchars(
                                $usuario['nombre']
                            );
                            ?>"

                            placeholder="Ingrese su nombre"
                        >

                    </div>

                    <!-- Correo -->

                    <div class="mb-4">

                        <label class="form-label fw-semibold">

                            <i class="bi bi-envelope-fill"></i>

                            Correo Electrónico

                        </label>

                        <input
                            type="email"
                            name="correo"
                            class="form-control"

                            value="<?php
                            echo htmlspecialchars(
                                $usuario['correo']
                            );
                            ?>"

                            placeholder="Ingrese su correo"
                        >

                    </div>

                    <!-- BOTON -->

                    <button
                        type="submit"
                        class="btn btn-warning
                               w-100 btn-custom">

                        <i class="bi bi-check-circle-fill"></i>

                        Actualizar Datos

                    </button>

                </form>

                <!-- MENSAJES -->

                <?php if (!empty($mensaje)) { ?>

                    <div class="alert
                                alert-warning
                                text-center mt-4">

                        <?php echo $mensaje; ?>

                    </div>

                <?php } ?>

                <!-- VOLVER -->

                <div class="text-center mt-4">

                    <a href="perfil.php"
                       class="btn btn-secondary">

                        <i class="bi bi-arrow-left-circle-fill"></i>

                        Volver al Perfil

                    </a>

                </div>

            </div>

        </div>

    </div>

    <!-- FOOTER -->

    <footer>

        <div class="container text-center">

            © 2026 Sistema Universitario

        </div>

    </footer>

</body>

</html>