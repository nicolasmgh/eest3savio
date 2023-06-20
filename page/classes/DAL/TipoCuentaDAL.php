<?php

class TipoCuentaDAL extends DAL
{

    public function getTiposCuentaArray()
    {
        $conexion = $this->conectar();

        $query = sprintf("SELECT * FROM tiposCuenta");
        $resultado = mysqli_query($conexion, $query);

        $tiposCuenta = [];

        while ($columna = mysqli_fetch_array($resultado)) {

            foreach ($tiposCuenta as $tipoCuenta) {
                $tipoCuentaObj = new TipoCuenta($columna['id'], $columna['tipoCuenta']);
                $tiposCuenta[] = $tipoCuentaObj;
            }
        }

        mysqli_close($conexion);
        return $tiposCuenta;
    }

    public function getTipoCuenta($id)
    {
        $conexion = parent::conectar();

        $query = sprintf(
            "SELECT * FROM tiposCuenta WHERE id = '%s'",
            $id
        );

        $resultado = mysqli_query($conexion, $query);
        $resultado = mysqli_fetch_array($resultado);

        mysqli_close($conexion);

        $tipoCuenta = new TipoCuenta($resultado['id'], $resultado['tipoCuenta']);
        return $tipoCuenta;
    }
}
