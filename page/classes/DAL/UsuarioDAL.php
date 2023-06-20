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

        $curso = mysqli_query($conexion, $query);
        $curso = mysqli_fetch_array($curso);

        $cursoObj = new Curso($curso['anio'], $curso['division'], $curso['id']);

        $tipoCuentaDAL = new TipoCuentaDAL();
        $tipoCuenta = $tipoCuentaDAL->getTipoCuenta($usuario->getTipoCuenta());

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

        return 0;
    }

    public function getUsuariosArray()
    {
        $conexion = $this->conectar();

        $query = sprintf("SELECT * FROM usuarios");
        $resultado = mysqli_query($conexion, $query);

        $cursoDAL = new CursoDAL();
        $cursos = $cursoDAL->getCursosArray();

        $usuarios = [];

        while ($columna = mysqli_fetch_array($resultado)) {

            foreach ($cursos as $curso) {
                if ($curso->getId() == $columna['idCurso']) {

                    $tipoCuentaDAL = new TipoCuentaDAL();
                    $tipoCuenta = $tipoCuentaDAL->getTipoCuenta($columna['idTipoCuenta']);

                    $usuario = new Usuario($columna['nombre'], $columna['apellido'], $columna['correo'], $columna['password'], $columna['legajo'], $curso, $tipoCuenta, $columna['id'], new DateTime($columna['fechaAlta']));
                    $usuarios[] = $usuario;
                }
            }
        }

        mysqli_close($conexion);
        return $usuarios;
    }

    public function getUsuario($id)
    {
        $conexion = $this->conectar();

        $query = sprintf(
            "SELECT * FROM usuarios WHERE id = '%s'",
            $id
        );

        $resultado = mysqli_query($conexion, $query);
        $resultado = mysqli_fetch_array($resultado);

        $cursoDAL = new CursoDAL();
        $curso = $cursoDAL->getCurso($resultado['idCurso']);

        $usuario = new Usuario($resultado['nombre'], $resultado['apellido'], $resultado['correo'], $resultado['password'], $resultado['legajo'], $curso, $resultado['idTipoCuenta'], $resultado['id'], new DateTime($resultado['fechaAlta']));


        return $usuario;
    }

    public function eliminarUsuario($id)
    {
    }
}
