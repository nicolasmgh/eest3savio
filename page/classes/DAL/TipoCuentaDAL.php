<?php

require_once("DAL.php");

class TipoCuentaDAL extends DAL
{

    public function getTiposCuentaArray()
    {
        $conexion = $this->conectar();

        $query = sprintf("SELECT * FROM tiposCuenta");
        $resultado = mysqli_query($conexion, $query);

        $tiposCuenta = [];

        while ($columna = mysqli_fetch_array($resultado)) {
            $tipoCuentaObj = new TipoCuenta($columna['id'], $columna['tipoCuenta']);
            $tiposCuenta[] = $tipoCuentaObj;
        }

        mysqli_close($conexion);
        return $tiposCuenta;
    }

    public function getTipoCuenta($tipoCuenta)
    {
        $conexion = parent::conectar();

        if (is_int($tipoCuenta)) {
            $query = sprintf(
                "SELECT * FROM tiposCuenta WHERE id = '%s'",
                $tipoCuenta
            );
        } else {
            $query = sprintf(
                "SELECT * FROM tiposCuenta WHERE tipoCuenta = '%s'",
                $tipoCuenta
            );
        }

        $resultado = mysqli_query($conexion, $query);
        $resultado = mysqli_fetch_array($resultado);

        mysqli_close($conexion);

        $tipoCuenta = new TipoCuenta($resultado['tipoCuenta'], $resultado['id']);
        return $tipoCuenta;
    }
}
