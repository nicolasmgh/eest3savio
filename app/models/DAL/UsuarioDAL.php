<?php

/**
 * Data Access Layer para Usuario
 * 
 * Gestiona todas las operaciones de base de datos relacionadas
 * con usuarios: CRUD, autenticación y búsquedas.
 * 
 * @package EEST3\Models\DAL
 * @extends DAL
 * @author EEST N°3 Eva Perón
 */
class UsuarioDAL extends DAL
{
    /**
     * Transforma una fila de BD en objeto Usuario
     * 
     * Carga automáticamente las relaciones con TipoCuenta y Curso.
     * 
     * @param array $row Fila de la tabla usuarios
     * @return Usuario Instancia del usuario
     */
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

    /**
     * Inserta un nuevo usuario en la base de datos
     * 
     * La contraseña se hashea automáticamente con bcrypt.
     * Resuelve automáticamente el ID del curso y tipo de cuenta.
     * 
     * @param Usuario $usuario Usuario a insertar (con password en texto plano)
     * @return bool True si se insertó correctamente
     */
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

    /**
     * Obtiene todos los usuarios del sistema
     * 
     * @return array<Usuario> Array de objetos Usuario
     */
    public function getUsuariosArray(): array
    {
        return $this->getAll("SELECT * FROM usuarios", []);
    }

    /**
     * Busca un usuario por su ID
     * 
     * @param int $id ID del usuario
     * @return Usuario|null Usuario encontrado o null
     */
    public function getUsuarioByID(int $id): ?Usuario
    {
        return $this->getOne(
            "SELECT * FROM usuarios WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Alias de getUsuarioByID para compatibilidad con código legacy
     * 
     * @param int $id ID del usuario
     * @return Usuario|null Usuario encontrado o null
     * @deprecated Usar getUsuarioByID() en código nuevo
     */
    public function getUsuario(int $id): ?Usuario
    {
        return $this->getUsuarioByID($id);
    }

    /**
     * Autentica un usuario por correo y contraseña
     * 
     * Verifica la contraseña usando password_verify() contra el hash
     * almacenado. Diferencia entre usuarios normales y administradores.
     * 
     * @param string $correo Correo electrónico del usuario
     * @param string $password Contraseña en texto plano
     * @param bool $isAdmin True para buscar solo administradores
     * @return Usuario|null Usuario autenticado o null si falla
     * 
     * @example
     * $usuario = $dal->getUsuarioByCredentials('admin@email.com', '1234', true);
     */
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

        // DEBUG - BORRAR DESPUÉS
        echo "<pre style='background:#fff;color:#000;padding:10px;'>";
        echo "=== DEBUG LOGIN ===\n";
        echo "Correo buscado: " . htmlspecialchars($correo) . "\n";
        echo "isAdmin: " . ($isAdmin ? 'true' : 'false') . "\n";
        echo "Usuario encontrado: " . ($fila ? 'SÍ' : 'NO') . "\n";
        if ($fila) {
            echo "ID: " . $fila['id'] . "\n";
            echo "Correo en DB: " . $fila['correo'] . "\n";
            echo "idTipoCuenta: " . $fila['idTipoCuenta'] . "\n";
            echo "Password en DB (primeros 20 chars): " . substr($fila['password'], 0, 20) . "...\n";
            echo "Largo password en DB: " . strlen($fila['password']) . "\n";
            echo "password_verify result: " . (password_verify($password, $fila['password']) ? 'TRUE' : 'FALSE') . "\n";
        }
        echo "</pre>";
        // FIN DEBUG

        if (!$fila) {
            return null;
        }

        // Verificar contraseña con password_verify
        if (!password_verify($password, $fila['password'])) {
            return null;
        }

        return $this->doLoad($fila);
    }

    /**
     * Elimina un usuario de la base de datos
     * 
     * @param int $id ID del usuario a eliminar
     * @return bool True si se eliminó correctamente
     * 
     * @warning Esta operación es irreversible
     */
    public function deleteUsuario(int $id): bool
    {
        return $this->execute(
            "DELETE FROM usuarios WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Actualiza los datos de un usuario existente
     * 
     * No modifica la contraseña. Para usuarios estándar,
     * también actualiza legajo y curso.
     * 
     * @param Usuario $usuario Usuario con los datos actualizados
     * @return bool True si se actualizó correctamente
     */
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

    /**
     * Obtiene todos los correos electrónicos de usuarios
     * 
     * Útil para validaciones de unicidad o envíos masivos.
     * 
     * @return array<string> Array de direcciones de correo
     */
    public function getCorreosArray(): array
    {
        $pdo = $this->conectar();
        $stmt = $pdo->query("SELECT correo FROM usuarios");
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
