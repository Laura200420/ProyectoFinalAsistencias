<?php

//inicia la sesión para poder acceder al usuario logueado
session_start();

//la respuesta siempre será JSON
header("Content-Type: application/json; charset=utf-8");

//conexión a la base de datos
require __DIR__ . "/../DatabaseConnection/connection.php";

//zona horaria para que las horas coincidan con Costa Rica
date_default_timezone_set("America/Costa_Rica");

//verifica que exista un usuario logueado en la sesión
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "ok" => false,
        "error" => "Sesión no válida"
    ]);
    exit;
}

//obtiene el id del usuario que inició sesión
$userId = (int) $_SESSION["user_id"];

//obtiene la acción que manda el javascript
$accion = $_GET["accion"] ?? "";

try {

    //OBTENER HISTORIAL DE ASISTENCIAS DEL USUARIO
    if ($accion === "historial") {

        //consulta todas las asistencias del usuario actual
        $stmt = $pdo->prepare("
            SELECT id, fecha, hora_entrada, hora_salida
            FROM asistencias
            WHERE usuariosID = ?
            ORDER BY fecha DESC
        ");
        $stmt->execute([$userId]);

        //guarda los resultados en un arreglo
        $historial = $stmt->fetchAll();

        //devuelve el historial al javascript
        echo json_encode([
            "ok" => true,
            "historial" => $historial
        ]);
        exit;
    }

    //REGISTRAR ENTRADA
    if ($accion === "entrada") {

        //obtiene fecha y hora actuales
        $fechaHoy = date("Y-m-d");
        $horaActual = date("H:i:s");

        //busca si ya existe un registro de hoy para este usuario
        $stmt = $pdo->prepare("
            SELECT id, hora_entrada, hora_salida
            FROM asistencias
            WHERE usuariosID = ? AND fecha = ?
        ");
        $stmt->execute([$userId, $fechaHoy]);
        $registro = $stmt->fetch();

        //si ya tiene entrada registrada hoy, se bloquea
        if ($registro && !empty($registro["hora_entrada"])) {
            echo json_encode([
                "ok" => false,
                "error" => "La entrada de hoy ya fue registrada"
            ]);
            exit;
        }

        //si existe registro del día pero sin entrada, se actualiza
        if ($registro) {

            $update = $pdo->prepare("
                UPDATE asistencias
                SET hora_entrada = ?
                WHERE id = ?
            ");
            $update->execute([$horaActual, $registro["id"]]);
        } else {

            //si no existe registro del día, se crea uno nuevo
            $insert = $pdo->prepare("
                INSERT INTO asistencias (usuariosID, fecha, hora_entrada, hora_salida)
                VALUES (?, ?, ?, NULL)
            ");
            $insert->execute([$userId, $fechaHoy, $horaActual]);
        }

        //respuesta al javascript
        echo json_encode([
            "ok" => true,
            "mensaje" => "Entrada registrada correctamente"
        ]);
        exit;
    }

    //REGISTRAR SALIDA
    if ($accion === "salida") {

        //obtiene fecha y hora actuales
        $fechaHoy = date("Y-m-d");
        $horaActual = date("H:i:s");

        //busca el registro de hoy
        $stmt = $pdo->prepare("
            SELECT id, hora_entrada, hora_salida
            FROM asistencias
            WHERE usuariosID = ? AND fecha = ?
        ");
        $stmt->execute([$userId, $fechaHoy]);
        $registro = $stmt->fetch();

        //no se puede registrar salida si no existe entrada
        if (!$registro || empty($registro["hora_entrada"])) {
            echo json_encode([
                "ok" => false,
                "error" => "Primero debe registrar la entrada"
            ]);
            exit;
        }

        //evita registrar salida más de una vez
        if (!empty($registro["hora_salida"])) {
            echo json_encode([
                "ok" => false,
                "error" => "La salida de hoy ya fue registrada"
            ]);
            exit;
        }

        //actualiza la hora de salida
        $update = $pdo->prepare("
            UPDATE asistencias
            SET hora_salida = ?
            WHERE id = ?
        ");
        $update->execute([$horaActual, $registro["id"]]);

        //respuesta al javascript
        echo json_encode([
            "ok" => true,
            "mensaje" => "Salida registrada correctamente"
        ]);
        exit;
    }

    //ELIMINAR UN REGISTRO COMPLETO DEL HISTORIAL
    if ($accion === "eliminar") {

        //obtiene el id del registro que llega por la URL
        $idRegistro = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

        if ($idRegistro <= 0) {
            http_response_code(400);
            echo json_encode([
                "ok" => false,
                "error" => "Id no válido"
            ]);
            exit;
        }

        //elimina solo si el registro pertenece al usuario logueado
        $delete = $pdo->prepare("
            DELETE FROM asistencias
            WHERE id = ? AND usuariosID = ?
        ");
        $delete->execute([$idRegistro, $userId]);

        //si no borró filas, el registro no existía o no era suyo
        if ($delete->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                "ok" => false,
                "error" => "Registro no encontrado"
            ]);
            exit;
        }

        echo json_encode([
            "ok" => true,
            "mensaje" => "Registro eliminado correctamente"
        ]);
        exit;
    }

    //si la acción no existe
    http_response_code(400);
    echo json_encode([
        "ok" => false,
        "error" => "Acción no válida"
    ]);
} catch (Throwable $e) {

    //manejo de errores del servidor
    http_response_code(500);
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}