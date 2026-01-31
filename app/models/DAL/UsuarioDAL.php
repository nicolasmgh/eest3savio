<?php

class UsuarioDAL extends DAL
{
    protected function doLoad(array $row): Usuario
    {
        $tipoCuentaDAL = new TipoCuentaDAL();
        $tipoCuenta = $tipoCuentaDAL->getTipoCuenta((int) $row['idTipoCuenta']);

        $cursoDAL = new CursoDAL();
        $curso = isset($row['idCurso']) ? $cursoDAL->getCurso((int) $row['idCurso']) : new Curso();

        $usuario = new Usuario(
            $row['nombre'],
            $row['apellido'],
            $row['correo'],
            $tipoCuenta,
            $row['legajo'] ?? '',
            $curso ?? new Curso(),
            $row['id'],
            new DateTime($row['fechaAlta'])
        );

        return $usuario;
    }

    public function insertUsuario(Usuario $usuario): bool
    {
        // Obtener ID del curso
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT id FROM cursos WHERE anio = :anio AND division = :division");
        $stmt->execute([
            'anio' => $usuario->getCurso()->getAnio(),
            'division' => $usuario->getCurso()->getDivision()
        ]);
        $cursoId = $stmt->fetchColumn();

        // Obtener ID del tipo de cuenta
        $tipoCuentaDAL = new TipoCuentaDAL();
        $tipoCuenta = $tipoCuentaDAL->getTipoCuenta($usuario->getTipoCuenta()->getTipoCuenta());

        return $this->execute(
            "INSERT INTO usuarios (nombre, apellido, correo, password, legajo, idCurso, idTipoCuenta) 
             VALUES (:nombre, :apellido, :correo, :password, :legajo, :idCurso, :idTipoCuenta)",
            [
                'nombre' => $usuario->getNombre(),
                'apellido' => $usuario->getApellido(),
                'correo' => $usuario->getCorreo(),
                'password' => password_hash($usuario->getPassword(), PASSWORD_DEFAULT),
                'legajo' => $usuario->getLegajo(),
                'idCurso' => $cursoId ?: null,
                'idTipoCuenta' => $tipoCuenta->getId()
            ]
        );
    }

    public function getUsuariosArray(): array
    {
        return $this->getAll("SELECT * FROM usuarios", []);
    }

    public function getUsuarioByID(int $id): ?Usuario
    {
        return $this->getOne(
            "SELECT * FROM usuarios WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Alias de getUsuarioByID para compatibilidad
     */
    public function getUsuario(int $id): ?Usuario
    {
        return $this->getUsuarioByID($id);
    }

    public function getUsuarioByCredentials(string $correo, string $password, bool $isAdmin = false): ?Usuario
    {
        $pdo = $this->conectar();

        if ($isAdmin) {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = :correo AND idTipoCuenta = 1");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE correo = :correo AND idTipoCuenta <> 1");
        }

        $stmt->execute(['correo' => $correo]);
        $fila = $stmt->fetch();

        if (!$fila) {
            return null;
        }

        // Verificar contraseña con password_verify
        if (!password_verify($password, $fila['password'])) {
            return null;
        }

        return $this->doLoad($fila);
    }

    public function deleteUsuario(int $id): bool
    {
        return $this->execute(
            "DELETE FROM usuarios WHERE id = :id",
            ['id' => $id]
        );
    }

    public function updateUsuario(Usuario $usuario): bool
    {
        $params = [
            'nombre' => $usuario->getNombre(),
            'apellido' => $usuario->getApellido(),
            'correo' => $usuario->getCorreo(),
            'id' => $usuario->getId()
        ];

        if ($usuario->getTipoCuenta()->getTipoCuenta() === 'Estandar') {
            // Obtener ID del curso
            $pdo = $this->conectar();
            $stmt = $pdo->prepare("SELECT id FROM cursos WHERE anio = :anio AND division = :division");
            $stmt->execute([
                'anio' => $usuario->getCurso()->getAnio(),
                'division' => $usuario->getCurso()->getDivision()
            ]);
            $cursoId = $stmt->fetchColumn();

            return $this->execute(
                "UPDATE usuarios SET nombre = :nombre, apellido = :apellido, 
                 correo = :correo, legajo = :legajo, idCurso = :idCurso WHERE id = :id",
                array_merge($params, [
                    'legajo' => $usuario->getLegajo(),
                    'idCurso' => $cursoId
                ])
            );
        }

        return $this->execute(
            "UPDATE usuarios SET nombre = :nombre, apellido = :apellido, correo = :correo WHERE id = :id",
            $params
        );
    }

    public function getCorreosArray(): array
    {
        $pdo = $this->conectar();
        $stmt = $pdo->query("SELECT correo FROM usuarios");
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
