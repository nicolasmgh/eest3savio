<?php

class TipoCuentaDAL extends DAL
{
    protected function doLoad(array $row): TipoCuenta
    {
        return new TipoCuenta($row['tipoCuenta'], $row['id']);
    }

    public function getTiposCuentaArray(): array
    {
        return $this->getAll("SELECT * FROM tiposCuenta", []);
    }

    public function getTipoCuenta(int|string $tipoCuenta): ?TipoCuenta
    {
        if (is_int($tipoCuenta)) {
            return $this->getOne(
                "SELECT * FROM tiposCuenta WHERE id = :id",
                ['id' => $tipoCuenta]
            );
        }

        return $this->getOne(
            "SELECT * FROM tiposCuenta WHERE tipoCuenta = :tipoCuenta",
            ['tipoCuenta' => $tipoCuenta]
        );
    }
}
