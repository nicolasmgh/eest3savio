<?php

require_once("../Usuario.php");
require_once("DAL.php");

class Usuario extends DAL
{
    public function insertCliente($cliente)
    {
        $conexion = parent::conectar();

        $query = (sprintf(
            "INSERT INTO clientes VALUES ('%s','%s','%s')",
            $cliente->getCuil(),
            $cliente->getNombre(),
            $cliente->getApellido()
        ));

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function getClientesArray()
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
    }
}
