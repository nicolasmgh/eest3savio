<?php

$host = "localhost";
$db = "eest3savio";
$user = "root";
$pass = "0906";

try {
    $conexion = new PDO("mysql:host = $host;dbname=$db", $user, $pass);
} catch (Exception $ex) {
    echo $ex;
}
