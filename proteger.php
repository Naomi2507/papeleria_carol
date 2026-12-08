<?php
// Protege las páginas internas: solo permite el acceso después de iniciar sesión.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
