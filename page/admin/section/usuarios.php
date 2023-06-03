<!-- <script type="text/javascript" src="main.js"></script> -->

<?php

include('../template/header.php');

// fecha
date_default_timezone_set('America/Argentina/Buenos_Aires');
$fecha = new DateTime();
$fechaAlta = $fecha->format('d/m/Y');

// recuperando datos
$id = (isset($_POST['id'])) ? $_POST['id'] : "";
$nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : "";
$apellido = (isset($_POST['apellido'])) ? $_POST['apellido'] : "";
$correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
$password = (isset($_POST['password'])) ? $_POST['password'] : "";
$legajo = (isset($_POST['legajo'])) ? $_POST['legajo'] : "";
$curso = (isset($_POST['curso'])) ? $_POST['curso'] : "";
$tipoCuenta = (isset($_POST['tipoCuenta'])) ? $_POST['tipoCuenta'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

include("../config/db.php");

// validando datos
switch ($accion) {
    case 'agregar':

        if ($nombre && $apellido && $correo && $password && $tipoCuenta && $accion) {

            if ($tipoCuenta == "Administrador" || $tipoCuenta == "Admin Supremo") {
                $legajo = "-";
                $curso = "-";
            }

            $sentencia = $conexion->prepare('INSERT INTO usuarios(nombre, apellido, correo, legajo, curso, tipoCuenta, fechaAlta, password) VALUES (:nombre, :apellido, :correo, :legajo, :curso, :tipoCuenta, :fechaAlta, :password)');
            $sentencia->bindParam(':nombre', $nombre);
            $sentencia->bindParam(':apellido', $apellido);
            $sentencia->bindParam(':correo', $correo);
            $sentencia->bindParam(':legajo', $legajo);
            $sentencia->bindParam(':curso', $curso);
            $sentencia->bindParam(':tipoCuenta', $tipoCuenta);
            $sentencia->bindParam(':fechaAlta', $fechaAlta);
            $sentencia->bindParam(':password', $password);

            $sentencia->execute();

            header('Location: usuarios.php');
        }

        break;

    case 'modificar':
        $sentencia = $conexion->prepare("UPDATE usuarios SET nombre=:nombre, apellido=:apellido, correo=:correo, legajo=:legajo, curso=:curso, tipoCuenta=:tipoCuenta, password=:password  WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->bindParam(':nombre', $nombre);
        $sentencia->bindParam(':apellido', $apellido);
        $sentencia->bindParam(':correo', $correo);
        $sentencia->bindParam(':legajo', $legajo);
        $sentencia->bindParam(':curso', $curso);
        $sentencia->bindParam(':tipoCuenta', $tipoCuenta);
        $sentencia->execute();

        header('Location: usuarios.php');

        break;
    case 'cancelar':
        header('Location: usuarios.php');
        break;

    case 'seleccionar':
        $sentencia = $conexion->prepare("SELECT * FROM usuarios WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->execute();

        $usuario = $sentencia->fetch(PDO::FETCH_LAZY);

        $nombre = $usuario['nombre'];
        $apellido = $usuario['apellido'];
        $correo = $usuario['correo'];
        $legajo = $usuario['legajo'];
        $curso = $usuario['curso'];
        $tipoCuenta = $usuario['tipoCuenta'];

        break;

    case 'borrar':
        $sentencia = $conexion->prepare("DELETE FROM usuarios WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->execute();

        $listaEventos = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        header('Location: usuarios.php');

        break;
}

$sentencia = $conexion->prepare("SELECT * FROM usuarios");
$sentencia->execute();

$listaUsuarios = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="left">
    <form method="post" enctype="multipart/form-data">
        <h2>agregar usuario</h2>

        id <input readonly type="number" name="id" id="id" value="<?php echo $id ?>"><br><br>
        nombre <input type="text" name="nombre" id="nombre" value="<?php echo $nombre ?>" required><br><br>
        apellido <input type="text" name="apellido" id="apellido" value="<?php echo $apellido ?>"><br><br>
        correo electrónico <input type="text" name="correo" id="correo" value="<?php echo $correo ?>"><br><br>
        contraseña <input type="text" name="password" id="password" value="<?php echo $password ?>"><br><br>
        legajo <input type="text" name="legajo" id="legajo" value="<?php echo $legajo ?>"><br><br>
        curso <input type="text" name="curso" id="curso" value="<?php echo $curso ?>"><br><br>
        tipo de cuenta <select name="tipoCuenta" id="tipoCuenta" <?php echo $accion == 'seleccionar' ? "disabled" : ""; ?>>
            <option value="<?php echo $tipoCuenta ? $tipoCuenta : "" ?>" disabled selected><?php echo $tipoCuenta ? $tipoCuenta : "Seleccione una opción" ?></option>
            <option value="Estandar">Estándar</option>
            <option value="Administrador">Administrador</option>
            <option value="Admin Supremo">Admin Supremo</option>
        </select>


        <br><br>

        <input type="submit" value="agregar" name="accion" id="agregar" <?php echo $accion == 'seleccionar' ? "disabled" : ""; ?>>
        <input type="submit" value="modificar" name="accion" id="modificar" <?php echo $accion != 'seleccionar' ? "disabled" : ""; ?>>
        <input type="submit" value="cancelar" name="accion" id="cancelar" <?php echo $accion != 'seleccionar' ? "disabled" : ""; ?>>
        <input type="reset" value="reiniciar formulario" <?php echo $accion == 'seleccionar' ? "disabled" : ""; ?>>
    </form>
</div>
<div class="right">
    <h2>gestionar usuarios existentes</h2>

    <table border="1">
        <thead>
            <tr>
                <th>id</th>
                <th>nombre</th>
                <th>apellido</th>
                <th>correo electrónico</th>
                <th>legajo</th>
                <th>curso</th>
                <th>tipo de cuenta</th>
                <th>fecha de alta</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listaUsuarios as $usuario) { ?>
                <tr>
                    <td><?php echo $usuario['id']; ?></td>
                    <td><?php echo $usuario['nombre']; ?></td>
                    <td><?php echo $usuario['apellido']; ?></td>
                    <td><?php echo $usuario['correo']; ?></td>
                    <td><?php echo $usuario['legajo']; ?></td>
                    <td><?php echo $usuario['curso']; ?></td>
                    <td><?php echo $usuario['tipoCuenta']; ?></td>
                    <td><?php echo $usuario['fechaAlta']; ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?php echo $usuario['id'] ?>">
                            <input type="submit" name="accion" value="seleccionar"> <input type="submit" name="accion" value="borrar">
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>