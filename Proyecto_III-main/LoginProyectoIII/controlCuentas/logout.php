<?php
//cierra sesión PHP y regresa al inicio

session_start();
session_destroy();

header("Location: ../pages/WelcomePage.php");
exit;