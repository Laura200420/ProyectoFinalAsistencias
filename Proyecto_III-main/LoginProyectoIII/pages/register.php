<!doctype html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Registro</title>
        <link rel="stylesheet" href="../css/styles.css?v=7">
    </head>

    <body>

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

                <h1>Crear cuenta</h1>
                <h2>Registra tus datos para ingresar al sistema</h2>

                <label for="email">Correo electrónico</label>
                <input type="email" id="email" placeholder="Digite su correo">

                <label for="password">Contraseña</label>
                <input type="password" id="password" placeholder="Digite su contraseña">

                <button onclick="registerUser()">Registrarse</button>
                <button onclick="window.location.href = 'WelcomePage.php'">Volver al inicio</button>

                <p id="msg"></p>

            </div>
        </main>

        <script src="../js/scripts.js?v=7"></script>
    </body>
</html>