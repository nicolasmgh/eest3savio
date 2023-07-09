<?php

ini_set('session.name', 'admin');
session_start();

$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3";

session_destroy();
header("Location: {$url}/admin");
