<?php

ini_set('session.name', 'admin');
session_start();

date_default_timezone_set('America/Argentina/Buenos_Aires');

require_once($_SERVER['DOCUMENT_ROOT'] . "/eest3savio/page3/app/config/require.php");
$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3";

if (!isset($_SESSION['admin'])) {
    header('Location: ' . $url . '/admin');
} else {
    $idUsuario = $_SESSION['idAdmin'];
}

echo $idUsuario;
