<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Bienvenida</title>
        <link rel="stylesheet" href="../css/styles.css?v=6">
    </head>

    <body class="bodyMain">

        <nav class="navbar">
            <div class="navbarTitulo">
                Sistema de Control de Asistencia
            </div>

            <div class="navbarDerecha">
                <button id="themeToggle" class="themeToggle" onclick="cambiarTema()" aria-label="Cambiar tema">
                    <span class="themeBall">☀</span>
                </button>
            </div>
        </nav>

        <main class="mainContenido">
            <div class="container">

                <h1>Bienvenido al Sistema de Registro de Asistencia</h1>

                <p>Por favor seleccione una opción para continuar</p>

                <div class="botones">
                    <button onclick="location.href = 'login.php'">Iniciar sesión</button>
                    <button onclick="location.href = 'register.php'">Registrarse</button>
                </div>
            </div>
        </main>

        <script src="../js/scripts.js?v=6"></script>
    </body>
</html>