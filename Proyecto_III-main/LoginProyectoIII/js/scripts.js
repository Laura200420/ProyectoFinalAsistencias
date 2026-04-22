//simula una espera para mostrar mensajes de carga
function esperarProceso() {
    return new Promise(function (resolve) {
        setTimeout(function () {
            resolve();
        }, 3000);
    });
}

//función de login usando Firebase API REST
async function login() {

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const msg = document.getElementById("msg");

    const apiKey = "AIzaSyB1W_OpP8Q1yjWBN9vpTdhs1vv-OmxDT7Q";
    const url = `https://identitytoolkit.googleapis.com/v1/accounts:signInWithPassword?key=${apiKey}`;

    const body = {
        email: email,
        password: password,
        returnSecureToken: true
    };

    try {

        msg.textContent = "Iniciando sesión...";
        await esperarProceso();

        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(body)
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error.message);
        }

        msg.textContent = "Verificando usuario...";

        const resPHP = await fetch("../controlCuentas/auth.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                firebaseUID: data.localId,
                email: data.email
            })
        });

        const dataPHP = await resPHP.json();

        if (!resPHP.ok || !dataPHP.ok) {
            throw new Error(dataPHP.error || "Error en el servidor");
        }

        msg.textContent = "Acceso correcto...";
        await esperarProceso();

        window.location.href = "MainPage.php";

    } catch (error) {
        msg.textContent = "Error: " + error.message;
    }
}

//función para registrar usuario en Firebase
async function registerUser() {

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value;
    const msg = document.getElementById("msg");

    const apiKey = "AIzaSyB1W_OpP8Q1yjWBN9vpTdhs1vv-OmxDT7Q";
    const url = `https://identitytoolkit.googleapis.com/v1/accounts:signUp?key=${apiKey}`;

    const body = {
        email: email,
        password: password,
        returnSecureToken: true
    };

    try {

        msg.textContent = "Creando cuenta...";
        await esperarProceso();

        const response = await fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(body)
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error.message);
        }

        msg.textContent = "Guardando usuario...";

        const resPHP = await fetch("../controlCuentas/auth.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                firebaseUID: data.localId,
                email: data.email
            })
        });

        const dataPHP = await resPHP.json();

        if (!resPHP.ok || !dataPHP.ok) {
            throw new Error(dataPHP.error || "Error en el servidor");
        }

        msg.textContent = "Cuenta creada correctamente";
        await esperarProceso();

        window.location.href = "MainPage.php";

    } catch (error) {
        msg.textContent = "Error: " + error.message;
    }
}

//función para cerrar sesión mostrando un pequeño mensaje antes de salir
async function cerrarSesion() {

    const msg = document.getElementById("msgCerrar");

    if (msg) {
        msg.textContent = "Cerrando sesión...";
    }

    setTimeout(function () {
        window.location.href = "../controlCuentas/logout.php";
    }, 2000);
}

//registrar entrada en MySQL
async function registrarEntrada() {
    try {
        const response = await fetch("../controlAsistencia/asistencia.php?accion=entrada");
        const data = await response.json();

        if (!data.ok) {
            alert(data.error);
            return;
        }

        alert(data.mensaje);
        await cargarHistorial();

    } catch (error) {
        alert("Error al registrar la entrada");
    }
}

//registrar salida en MySQL
async function registrarSalida() {
    try {
        const response = await fetch("../controlAsistencia/asistencia.php?accion=salida");
        const data = await response.json();

        if (!data.ok) {
            alert(data.error);
            return;
        }

        alert(data.mensaje);
        await cargarHistorial();

    } catch (error) {
        alert("Error al registrar la salida");
    }
}

//cargar historial personal desde MySQL
async function cargarHistorial() {

    const tabla = document.getElementById("tablaAsistencia");

    if (!tabla) {
        return;
    }

    try {
        const response = await fetch("../controlAsistencia/asistencia.php?accion=historial");
        const data = await response.json();

        if (!data.ok) {
            tabla.innerHTML = `
                <tr>
                    <td colspan="4">No se pudo cargar el historial</td>
                </tr>
            `;
            return;
        }

        tabla.innerHTML = "";

        if (data.historial.length === 0) {
            tabla.innerHTML = `
                <tr>
                    <td colspan="4">No hay asistencias registradas</td>
                </tr>
            `;
            return;
        }

        data.historial.forEach(function (registro) {
            tabla.innerHTML += `
                <tr>
                    <td>${registro.fecha}</td>
                    <td>${registro.hora_entrada ?? ""}</td>
                    <td>${registro.hora_salida ?? ""}</td>
                    <td>
                        <button class="btnEliminar" onclick="eliminarRegistro(${registro.id})">X</button>
                    </td>
                </tr>
            `;
        });

    } catch (error) {
        tabla.innerHTML = `
            <tr>
                <td colspan="4">Error al conectar con el servidor</td>
            </tr>
        `;
    }
}

//elimina un registro completo del historial
async function eliminarRegistro(id) {

    const confirmar = confirm("¿Desea eliminar este registro completo?");

    if (!confirmar) {
        return;
    }

    try {
        const response = await fetch(`../controlAsistencia/asistencia.php?accion=eliminar&id=${id}`);
        const data = await response.json();

        if (!data.ok) {
            alert(data.error);
            return;
        }

        alert(data.mensaje);
        await cargarHistorial();

    } catch (error) {
        alert("Error al eliminar el registro");
    }
}

//actualiza el icono del interruptor segun el tema actual
function actualizarIconoTema() {
    const body = document.body;
    const bolita = document.querySelector(".themeBall");

    if (!bolita) {
        return;
    }

    if (body.classList.contains("dark-mode")) {
        bolita.textContent = "🌙";
    } else {
        bolita.textContent = "☀";
    }
}

//cambia entre tema claro y oscuro
function cambiarTema() {
    const body = document.body;

    body.classList.toggle("dark-mode");

    if (body.classList.contains("dark-mode")) {
        localStorage.setItem("tema", "oscuro");
    } else {
        localStorage.setItem("tema", "claro");
    }

    actualizarIconoTema();
}

//carga el tema guardado al entrar
function cargarTemaGuardado() {
    const temaGuardado = localStorage.getItem("tema");

    if (temaGuardado === "oscuro") {
        document.body.classList.add("dark-mode");
    } else {
        document.body.classList.remove("dark-mode");
    }

    actualizarIconoTema();
}

//cargar historial al abrir la página principal
window.onload = function () {
    cargarTemaGuardado();

    if (document.getElementById("tablaAsistencia")) {
        cargarHistorial();
    }
};