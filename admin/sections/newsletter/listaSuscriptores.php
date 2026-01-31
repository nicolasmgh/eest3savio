<?php
require_once(__DIR__ . '/../../config.php');

$accion = isset($_POST['accion']) ? $_POST['accion'] : "";
$suscriptorDAL = new SuscriptorDAL();

switch ($accion) {
    case 'Borrar':
        // Validar token CSRF
        if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            die('Token de seguridad inválido.');
        }
        
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($id > 0) {
            $suscriptorDAL->eliminarSuscriptor($id);
        }
        header('Location: listaSuscriptores.php?borrado=1');
        exit;
}

include('../../templates/header.php');
$suscriptores = $suscriptorDAL->getAllSuscriptores();
$totalActivos = $suscriptorDAL->contarActivos();
?>

<main id="main-content" role="main">
    <h1>Suscriptores del Newsletter</h1>
    
    <?php if (isset($_GET['borrado'])): ?>
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px;">
            Suscriptor eliminado correctamente.
        </div>
    <?php endif; ?>

    <div class="stats" style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px;">
        <strong>Total de suscriptores activos:</strong> <?= $totalActivos ?> de <?= count($suscriptores) ?>
    </div>

    <table id="table" class="cell-border" aria-label="Lista de suscriptores del newsletter">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Email</th>
                <th scope="col">Fecha de suscripción</th>
                <th scope="col">Estado</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($suscriptores as $suscriptor) : ?>
            <tr>
                <td><?= $suscriptor->getId(); ?></td>
                <td><?= htmlspecialchars($suscriptor->getEmail()); ?></td>
                <td>
                    <time datetime="<?= $suscriptor->getFechaSuscripcion()->format('Y-m-d') ?>">
                        <?= $suscriptor->getFechaSuscripcion()->format("d/m/Y H:i") ?>
                    </time>
                </td>
                <td>
                    <span class="badge <?= $suscriptor->isActivo() ? 'badge-success' : 'badge-danger' ?>">
                        <?= $suscriptor->isActivo() ? 'Activo' : 'Dado de baja' ?>
                    </span>
                </td>
                <td class="acciones">
                    <form method="post" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este suscriptor?');">
                        <?= AuthService::csrfField() ?>
                        <input type="hidden" name="id" value="<?= $suscriptor->getId() ?>">
                        <button type="submit" 
                                name="accion" 
                                value="Borrar" 
                                class="btn-borrar"
                                aria-label="Eliminar suscriptor: <?= htmlspecialchars($suscriptor->getEmail()) ?>">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>

<style>
    table {
        font-size: 13px;
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #252525;
        color: white;
    }

    tr:hover {
        background-color: #f5f5f5;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: bold;
    }

    .badge-success {
        background-color: #d4edda;
        color: #155724;
    }

    .badge-danger {
        background-color: #f8d7da;
        color: #721c24;
    }

    .btn-borrar {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .btn-borrar:hover {
        background-color: #c82333;
    }

    .acciones form {
        display: inline;
    }

    h1 {
        font-size: 28px;
        margin-bottom: 20px;
    }

    main {
        padding: 20px;
        max-width: 1200px;
        margin: 100px auto 0;
    }
</style>

<?php include('../../templates/footer.php'); ?>
