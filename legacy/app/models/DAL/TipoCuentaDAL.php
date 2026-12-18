<?php

/**
 * Data Access Layer para TipoCuenta
 * 
 * Gestiona las operaciones de lectura para tipos de cuenta.
 * Los tipos son fijos y no se modifican desde la aplicación.
 * 
 * @package EEST3\Models\DAL
 * @extends DAL
 * @author EEST N°3 Eva Perón
 */
class TipoCuentaDAL extends DAL
{
    /**
     * Transforma una fila de BD en objeto TipoCuenta
     * 
     * @param array $row Fila de la tabla tiposCuenta
     * @return TipoCuenta Instancia del tipo de cuenta
     */
    protected function doLoad(array $row): TipoCuenta
    {
        return new TipoCuenta($row['tipoCuenta'], $row['id']);
    }

    /**
     * Obtiene todos los tipos de cuenta
     * 
     * @return array<TipoCuenta> Array de objetos TipoCuenta
     */
    public function getTiposCuentaArray(): array
    {
        return $this->getAll("SELECT * FROM tiposCuenta", []);
    }

    /**
     * Busca un tipo de cuenta por ID o nombre
     * 
     * @param int|string $tipoCuenta ID numérico o nombre del tipo
     * @return TipoCuenta|null Tipo encontrado o null
     * 
     * @example
     * $tipo = $dal->getTipoCuenta(1);           // Por ID
     * $tipo = $dal->getTipoCuenta('Estandar');  // Por nombre
     */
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
