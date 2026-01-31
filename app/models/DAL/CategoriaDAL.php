<?php

class CategoriaDAL extends DAL
{
    protected function doLoad(array $row): Categoria
    {
        return new Categoria($row['id'], $row['categoria']);
    }

    public function insertCategoria(Categoria $categoria): bool
    {
        return $this->execute(
            "INSERT INTO categorias (categoria) VALUES (:categoria)",
            ['categoria' => $categoria->getCategoria()]
        );
    }

    public function getCategoriasArray(): array
    {
        $query = "SELECT * FROM categorias";
        return $this->getAll($query, []);
    }

    public function getCategoria(int $id): Categoria
    {
        return $this->getOne(
                "SELECT * FROM categorias WHERE id = :id",
                ['id' => $id]
            );
    }

    public function deleteCategoria(int $id): bool
    {
        return $this->execute(
            "DELETE FROM categorias WHERE id = :id",
            ['id' => $id]
        );
    }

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
