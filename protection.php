<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['mealpro_access']) || $_SESSION['mealpro_access'] !== true) {
    header('Location: /mealpro/gate.php');
    exit;
}