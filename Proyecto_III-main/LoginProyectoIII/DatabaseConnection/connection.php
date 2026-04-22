<?php
//conecta con MySQL y deja $pdo listo para consultas

$host = "localhost";
$dbname = "asistencia_personal";
$user = "root";
$pass = "Admin$1234";

try {
  $pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $user,
    $pass,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
  );
} catch (Exception $e) {
  http_response_code(500);
  echo "Error conectando a MySQL";
  exit;
}