<?php

require_once("../Usuario.php");
require_once("DAL.php");

class Usuario extends DAL
{
    public function insertUsuario($usuario)
    {
        $conexion = $this->conectar();

        $query = (sprintf(
            "INSERT INTO usuarios(nombre, apellido, correo, password, legajo, idCurso, tipoCuenta) VALUES ('%s','%s','%s','%s','%s','%s','%s')",
            $usuario->getNombre(),
            $usuario->getApellido(),
            $usuario->getCorreo(),
            $usuario->getPassword(),
            $usuario->getLegajo(),
            $usuario->getCurso()->getId(),
            $usuario->getTipoCuenta()
        ));

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    /* public function getClientesArray()
    {
        $conexion = parent::conectar();

        $query = (sprintf("SELECT * FROM clientes"));
        $resultado = mysqli_query($conexion, $query);

        $registros = array();

        while ($columna = mysqli_fetch_array($resultado)) {
            $cliente = new Cliente($columna["nombre"], $columna["apellido"], $columna["cuil"]);
            $registros[] = $cliente;
        }

        mysqli_close($conexion);

        return $registros;
    }

    public function getCliente($cuil)
    {
        $conexion = parent::conectar();

        $query = (sprintf(
            "SELECT * FROM clientes WHERE cuil = '%s'",
            $cuil
        ));

        $cliente = mysqli_query($conexion, $query);
        $cliente = mysqli_fetch_array($cliente);

        return $cliente;
    } */
}
