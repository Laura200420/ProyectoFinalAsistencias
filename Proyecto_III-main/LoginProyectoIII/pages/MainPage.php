<?php
//página principal después de iniciar sesión

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: WelcomePage.php");
    exit;
}

//correo del usuario logueado
$email = $_SESSION["email"];
?>
<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Página principal</title>
        <link rel="stylesheet" href="../css/styles.css?v=6">
    </head>

    <body class="bodyMain">

        <nav class="navbar">
            <div class="navbarTitulo">
                Sistema de Control de Asistencia
            </div>

            <div class="navbarDerecha">

                <p class="usuarioActivo">
                    <span class="labelCuenta">Cuenta activa:</span>
                    <span class="correoCuenta"><?php echo htmlspecialchars($email); ?></span>
                </p>

                <button id="themeToggle" class="themeToggle" onclick="cambiarTema()" aria-label="Cambiar tema">
                    <span class="themeBall">☀</span>
                </button>

                <button class="btnNavbarCerrar" onclick="cerrarSesion()">
                    Cerrar sesión
                </button>
            </div>
        </nav>

        <main class="mainContenido">
            <div class="container">

                <h1>Control de Asistencia</h1>
                <h2>Registro diario de entrada y salida</h2>

                <div class="botones">
                    <button onclick="registrarEntrada()">Registrar Entrada</button>
                    <button onclick="registrarSalida()">Registrar Salida</button>
                </div>

                <h3>Registro de Asistencia</h3>

                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Hora Entrada</th>
                            <th>Hora Salida</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>
                    <tbody id="tablaAsistencia"></tbody>
                </table>

                <p id="msgCerrar"></p>

            </div>
        </main>

        <script src="../js/scripts.js?v=6"></script>
    </body>
</html>