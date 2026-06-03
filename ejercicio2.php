<?php
$nota1 = rand(0, 100);
$nota2 = rand(0, 100);
$nota3 = rand(0, 100);

$promedio = ($nota1 + $nota2 + $nota3) / 3;
$condicion = ($promedio >= 70) ? 'Aprobado' : 'Reprobado';

include 'include/header.php';
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="card-title">Ejercicio 2</h1>
            <h5 class="card-subtitle mb-3 text-muted">Calculadora de promedio de 3 calificaciones</h5>

            <div class="alert alert-info">
                Nota 1: <strong><?php echo $nota1; ?></strong><br>
                Nota 2: <strong><?php echo $nota2; ?></strong><br>
                Nota 3: <strong><?php echo $nota3; ?></strong><br>
                Promedio: <strong><?php echo number_format($promedio, 2); ?></strong><br>
                Condicion del estudiante: <strong><?php echo $condicion; ?></strong>
            </div>

            <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
