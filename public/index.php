<?php
session_start();

if (isset($_SESSION['admin'])) {
    header('Location: ../app/views/dashboard/dashboard-principal.php');
    exit;
}

if (isset($_SESSION['empresa'])) {
    header('Location: ../app/views/dashboard/dashboard-principal.php');
    exit;
}

if (isset($_SESSION['consultor'])) {
    header('Location: ../app/views/dashboard/dashboard-consultor.php');
    exit;
}

if (isset($_SESSION['contabilista'])) {
    header('Location: ../app/views/dashboard/dashboard-contabilista.php');
    exit;
}

header('Location: landing/index.html');
exit;
?>
