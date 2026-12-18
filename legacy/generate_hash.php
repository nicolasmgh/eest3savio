<?php
/**
 * Script temporal para generar hash de contraseña
 * ELIMINAR DESPUÉS DE USAR
 */
$password = '1234';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Contraseña: $password\n";
echo "Hash: $hash\n";
echo "\n";
echo "Query SQL:\n";
echo "UPDATE usuarios SET password = '$hash' WHERE correo = 'admin@eest3savio.edu.ar';\n";
