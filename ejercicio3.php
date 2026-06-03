<?php
$valorDolarEnColones = 450.00; // Valor fijo del dolar en colones
$dolares = rand(1, 100000);
$colones = $dolares * $valorDolarEnColones;

include 'include/header.php';
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="card-title">Ejercicio 3</h1>
            <h5 class="card-subtitle mb-3 text-muted">Conversion de dolares a colones</h5>

            <div class="alert alert-info">
                Valor del dolar en colones: <strong><?php echo number_format($valorDolarEnColones, 2); ?></strong><br>
                Cantidad de dolares a cambiar: <strong><?php echo number_format($dolares, 2); ?></strong><br>
                Cantidad de colones: <strong><?php echo number_format($colones, 2); ?></strong>
            </div>

            <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
