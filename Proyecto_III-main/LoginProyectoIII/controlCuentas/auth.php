<?php

//recibe los datos del usuario autenticado desde Firebase
//crea o busca el usuario en MySQL y luego abre la sesión en PHP

session_start();
header("Content-Type: application/json; charset=utf-8");

require __DIR__ . "/../DatabaseConnection/connection.php";

//leo el body JSON que manda fetch
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

//verifico que vengan los datos mínimos necesarios
if (!isset($data["firebaseUID"]) || !isset($data["email"])) {
    http_response_code(400);
    echo json_encode([
        "ok" => false,
        "error" => "Faltan datos"
    ]);
    exit;
}

$firebaseUID = trim($data["firebaseUID"]);
$email = trim($data["email"]);

try {
    //busco si el usuario ya existe en la base por el UID de Firebase
    $stmt = $pdo->prepare("SELECT id, email FROM usuarios WHERE firebaseUID = ?");
    $stmt->execute([$firebaseUID]);
    $usuario = $stmt->fetch();

    if (!$usuario) {
        //si no existe, lo inserto por primera vez
        $insert = $pdo->prepare("INSERT INTO usuarios (firebaseUID, email) VALUES (?, ?)");
        $insert->execute([$firebaseUID, $email]);
        $userId = (int) $pdo->lastInsertId();
    } else {
        //si ya existe, reutilizo su id local
        $userId = (int) $usuario["id"];

        //si el correo cambió en Firebase, lo actualizo también en MySQL
        if ($email !== $usuario["email"]) {
            $update = $pdo->prepare("UPDATE usuarios SET email = ? WHERE id = ?");
            $update->execute([$email, $userId]);
        }
    }

    //guardo los datos básicos en la sesión
    $_SESSION["user_id"] = $userId;
    $_SESSION["firebase_uid"] = $firebaseUID;
    $_SESSION["email"] = $email;

    echo json_encode([
        "ok" => true
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "ok" => false,
        "error" => $e->getMessage()
    ]);
}