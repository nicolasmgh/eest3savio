<?php

$host = "localhost";
$db = "eest3savio";
$user = "root";
$password = "0906";

try {
    $conexion = new PDO("mysql:host = $host;dbname=$db", $user, $password);
} catch (Exception $ex) {
    echo $ex;
}
