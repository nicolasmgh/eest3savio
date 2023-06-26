<?php
ini_set('session.name', 'admin');
session_start();

session_destroy();
header('Location: index.php');
