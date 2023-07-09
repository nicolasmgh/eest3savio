<?php

ini_set('session.name', 'estandar');
session_start();

session_destroy();

header('Location: index.php');
