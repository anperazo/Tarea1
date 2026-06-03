<?php
date_default_timezone_set('America/Costa_Rica');

$fechaHoraActual = date('d/m/Y h:i:s A');
$anoActual = date('Y');

include 'include/header.php';
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="card-title">Ejercicio 4</h1>
            <h5 class="card-subtitle mb-3 text-muted">Mostrar fecha y ano actual</h5>

            <div class="alert alert-info">
                Fecha y hora actual del sistema: <strong><?php echo $fechaHoraActual; ?></strong><br>
                Año actual del sistema: <strong><?php echo $anoActual; ?></strong>
            </div>

            <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
