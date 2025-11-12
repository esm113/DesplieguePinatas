<?php
function estaLogueado() {
    return isset($_SESSION['usuario']);
}

function esAdmin() {
    return estaLogueado() && $_SESSION['usuario']['rol'] === 'admin';
}

function requerirLogin() {
    if (!estaLogueado()) {
        header('Location: login.php');
        exit;
    }
}

function requerirAdmin() {
    requerirLogin();
    if (!esAdmin()) {
        header('Location: Inicio.php');
        exit;
    }
}
?>