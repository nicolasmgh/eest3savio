<?php

require_once("DAL.php");
require_once("CursoDAL.php");
require_once('/Apache24/htdocs/eest3savio/page/classes/Usuario.php');
require_once("/Apache24/htdocs/eest3savio/page/classes/Curso.php");
require_once("/Apache24/htdocs/eest3savio/page/classes/TipoCuenta.php");
require_once("/Apache24/htdocs/eest3savio/page/classes/DAL/TipoCuentaDAL.php");

class UsuarioDAL extends DAL
{
    public function insertUsuario($usuario)
    {
        $conexion = $this->conectar();

        $query = (sprintf(
            "SELECT * FROM cursos WHERE anio = '%s' AND division = '%s'",
            $usuario->getCurso()->getAnio(),
            $usuario->getCurso()->getDivision()
        ));

        $cursoObj = new Curso();

        $curso = mysqli_query($conexion, $query);
        $curso = mysqli_fetch_array($curso);

        $cursoObj->setAnio($curso['anio']);
        $cursoObj->setDivision($curso['division']);
        $cursoObj->setId($curso['id']);


        $tipoCuentaDAL = new TipoCuentaDAL();
        $tipoCuenta = $tipoCuentaDAL->getTipoCuenta($usuario->getTipoCuenta()->getTipoCuenta());

        $query = (sprintf(
            "INSERT INTO usuarios(nombre, apellido, correo, password, legajo, idCurso, idTipoCuenta) VALUES ('%s','%s','%s','%s','%s','%s','%s')",
            $usuario->getNombre(),
            $usuario->getApellido(),
            $usuario->getCorreo(),
            $usuario->getPassword(),
            $usuario->getLegajo(),
            $cursoObj->getId(),
            $tipoCuenta->getId()
        ));

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function getUsuariosArray()
    {
        $conexion = $this->conectar();

        $query = sprintf("SELECT * FROM usuarios");
        $resultado = mysqli_query($conexion, $query);

        $cursoDAL = new CursoDAL();
        $usuarios = [];

        while ($columna = mysqli_fetch_array($resultado)) {

            $tipoCuentaDAL = new TipoCuentaDAL();
            $tipoCuenta = $tipoCuentaDAL->getTipoCuenta(intval($columna['idTipoCuenta']));

            $curso = new Curso();
            $usuario = new Usuario($columna['nombre'], $columna['apellido'], $columna['correo'], $tipoCuenta, "", $curso, $columna['id'], new DateTime($columna['fechaAlta']));

            if (isset($columna['legajo'])) {
                $usuario->setLegajo($columna['legajo']);
            }

            if (isset($columna['idCurso'])) {
                $curso = $cursoDAL->getCurso($columna['idCurso']);
                $usuario->setCurso($curso);
            }

            $usuarios[] = $usuario;
        }


        mysqli_close($conexion);
        return $usuarios;
    }

    public function getUsuario($data)
    {
        $conexion = $this->conectar();

        if (is_int($data)) {
            $query = sprintf(
                "SELECT * FROM usuarios WHERE id = '%s'",
                $data
            );
        } else {
            if (isset($data['tipoUsuario'])) {
                $query = sprintf(
                    "SELECT * FROM USUARIOS WHERE correo = '%s' AND password = '%s' AND idTipoCuenta = 1",
                    $data['correo'],
                    $data['password'],
                );
            } else {
                $query = sprintf(
                    "SELECT * FROM USUARIOS WHERE correo = '%s' AND password = '%s' AND idTipoCuenta <> 1",
                    $data['correo'],
                    $data['password'],
                );
            }
        }

        $resultado = mysqli_query($conexion, $query);
        $resultado = mysqli_fetch_array($resultado);

        if (empty($resultado)) {
            $mensaje = "ERROR: el usuario o la contraseña son incorrectos.";
            return $mensaje;
        };

        $cursoDAL = new CursoDAL();
        $curso = $cursoDAL->getCurso($resultado['idCurso']);

        $tipoCuentaDAL = new TipoCuentaDAL();
        $tipoCuenta = $tipoCuentaDAL->getTipoCuenta(intval($resultado['idTipoCuenta']));

        $usuario = new Usuario($resultado['nombre'], $resultado['apellido'], $resultado['correo'], $tipoCuenta, "", $curso, $resultado['id'], new DateTime($resultado['fechaAlta']));

        if (isset($resultado['legajo'])) {
            $usuario->setLegajo($resultado['legajo']);
        }
        mysqli_close($conexion);
        return $usuario;
    }

    public function eliminarUsuario($id)
    {
        $conexion = $this->conectar();

        $query = sprintf(
            "DELETE FROM usuarios WHERE id = '%s'",
            $id
        );

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function updateUsuario($usuario)
    {
        $conexion = $this->conectar();

        if ($usuario->getTipoCuenta()->getTipoCuenta() == 'Estandar') {

            $query = (sprintf(
                "SELECT * FROM cursos WHERE anio = '%s' AND division = '%s'",
                $usuario->getCurso()->getAnio(),
                $usuario->getCurso()->getDivision()
            ));

            $curso = mysqli_query($conexion, $query);
            $curso = mysqli_fetch_array($curso);

            $query = (sprintf(
                "UPDATE usuarios SET nombre = '%s', apellido = '%s', correo = '%s', legajo = '%s', idCurso = '%s' WHERE id = '%s'",
                $usuario->getNombre(),
                $usuario->getApellido(),
                $usuario->getCorreo(),
                $usuario->getLegajo(),
                $curso['id'],
                $usuario->getId()
            ));

            mysqli_query($conexion, $query);
        } else {
            $query = (sprintf(
                "UPDATE usuarios SET nombre = '%s', apellido = '%s', correo = '%s' WHERE id = '%s'",
                $usuario->getNombre(),
                $usuario->getApellido(),
                $usuario->getCorreo(),
                $usuario->getId()
            ));

            mysqli_query($conexion, $query);
        }

        mysqli_close($conexion);
    }

    public function getCorreosArray()
    {
        $conexion = $this->conectar();

        $query = sprintf("SELECT correo FROM usuarios");
        $resultado = mysqli_query($conexion, $query);

        $correos = [];

        while ($columna = mysqli_fetch_array($resultado)) {
            $correos[] = $columna['correo'];
        }

        mysqli_close($conexion);
        return $correos;
    }
}
