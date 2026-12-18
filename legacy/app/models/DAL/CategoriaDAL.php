<?php

/**
 * Data Access Layer para Categoria
 * 
 * Gestiona las operaciones CRUD para categorías de noticias.
 * 
 * @package EEST3\Models\DAL
 * @extends DAL
 * @author EEST N°3 Eva Perón
 */
class CategoriaDAL extends DAL
{
    /**
     * Transforma una fila de BD en objeto Categoria
     * 
     * @param array $row Fila de la tabla categorias
     * @return Categoria Instancia de la categoría
     */
    protected function doLoad(array $row): Categoria
    {
        return new Categoria($row['id'], $row['categoria']);
    }

    /**
     * Inserta una nueva categoría
     * 
     * @param Categoria $categoria Categoría a insertar
     * @return bool True si se insertó correctamente
     */
    public function insertCategoria(Categoria $categoria): bool
    {
        return $this->execute(
            "INSERT INTO categorias (categoria) VALUES (:categoria)",
            ['categoria' => $categoria->getCategoria()]
        );
    }

    /**
     * Obtiene todas las categorías
     * 
     * @return array<Categoria> Array de objetos Categoria
     */
    public function getCategoriasArray(): array
    {
        $query = "SELECT * FROM categorias";
        return $this->getAll($query, []);
    }

    /**
     * Busca una categoría por su ID
     * 
     * @param int $id ID de la categoría
     * @return Categoria Categoría encontrada
     * 
     * @throws Exception Si no se encuentra la categoría
     */
    public function getCategoria(int $id): Categoria
    {
        return $this->getOne(
                "SELECT * FROM categorias WHERE id = :id",
                ['id' => $id]
            );
    }

    /**
     * Elimina una categoría
     * 
     * @param int $id ID de la categoría a eliminar
     * @return bool True si se eliminó correctamente
     * 
     * @warning Puede causar errores si hay noticias asociadas
     */
    public function deleteCategoria(int $id): bool
    {
        return $this->execute(
            "DELETE FROM categorias WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Actualiza los datos de una categoría
     * 
     * @param Categoria $categoria Categoría con datos actualizados
     * @return bool True si se actualizó correctamente
     */
    public function updateCategoria(Categoria $categoria): bool
    {
        return $this->execute(
            "UPDATE categorias SET categoria = :categoria WHERE id = :id",
            [
                'categoria' => $categoria->getCategoria(),
                'id' => $categoria->getId()
            ]
        );
    }
}
