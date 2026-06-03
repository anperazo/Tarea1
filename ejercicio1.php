<?php
$horas = rand(1, 1000);
$minutos = $horas * 60;

include 'include/header.php';
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="card-title">Ejercicio 1</h1>
            <h5 class="card-subtitle mb-3 text-muted">Conversion de horas a minutos</h5>

            <div class="alert alert-info">
                Cantidad de horas: <strong><?php echo $horas; ?></strong><br>
                Cantidad de minutos: <strong><?php echo $minutos; ?></strong>
            </div>

            <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
