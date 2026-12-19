<?php
declare(strict_types=1);

namespace App\Admin;

use App\Core\Rol;
use App\Repositories\Tabla;

/**
 * Definición de un ABM del panel. Las definiciones están en config/recursos.php
 * y RecursoController hace el listado, alta, edición y baja con estas reglas.
 */
final readonly class Recurso
{
    public Tabla $tabla;

    /**
     * @param array<string, string> $reglas    campo => reglas del Validator
     * @param array<string, string> $filtros   parámetro de la URL => columna (igualdad)
     * @param list<string> $busqueda           columnas donde busca ?q=
     * @param array<string, array{0:string,1:string,2?:bool}> $subidas campo => [tipo, carpeta, obligatorio]
     * @param list<string> $ocultos            columnas que nunca se devuelven
     * @param list<string> $acciones           listar, ver, crear, editar, borrar
     * @param ?\Closure(array $datos, ?array $actual): array $antesDeGuardar
     * @param ?\Closure(int $id, array $entrada): void $despuesDeGuardar
     * @param ?\Closure(array $actual): void $antesDeBorrar
     * @param ?\Closure(array $fila): array $detalle  agrega datos relacionados al "ver"
     */
    public function __construct(
        string $tabla,
        public Rol $rol,
        public array $reglas,
        public string $orden = 'id DESC',
        public array $filtros = [],
        public array $busqueda = [],
        public ?string $slugDesde = null,
        public array $subidas = [],
        public array $ocultos = [],
        public array $acciones = ['listar', 'ver', 'crear', 'editar', 'borrar'],
        public ?\Closure $antesDeGuardar = null,
        public ?\Closure $despuesDeGuardar = null,
        public ?\Closure $antesDeBorrar = null,
        public ?\Closure $detalle = null,
    ) {
        $this->tabla = new Tabla($tabla);
    }

    public function puede(string $accion): bool
    {
        return in_array($accion, $this->acciones, true);
    }

    public function limpiar(array $fila): array
    {
        return array_diff_key($fila, array_flip($this->ocultos));
    }
}
