<?php 
include 'include/header.php'; 

$ejercicios = [
    "ejercicio1.php" => "Ejercicio 1: Conversion de horas a minutos",
    "ejercicio2.php" => "Ejercicio 2: Promedio de 3 calificaciones",
    "ejercicio3.php" => "Ejercicio 3: Conversion de dolares a colones",
    "ejercicio4.php" => "Ejercicio 4: Fecha y ano actual",
    "ejercicio5.php" => "Ejercicio 5: Tabla de productos"
];

?>

<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h1 class="card-title">Mini Sitio de Ejercicios en PHP</h1>
            <p class="card-text">
                Nombre del estudiante: <strong>Andres Alonso Peralta Azofeifa</strong><br>
                Curso: <strong>Programacion IV</strong><br>
                Profesor: <strong>Henry Picado</strong><br>
                Cuatrimestre: <strong>II Cuatrimestre 2026</strong><br>
                <strong><em>Utiliza el menu para navegar entre los ejercicios practicos.</em></strong>
            </p>

            <hr>

            <h5>Lista de ejercicios</h5>
                <div class="list-group">
                <?php foreach ($ejercicios as $archivo => $texto): ?>
                <a href="<?php echo $archivo; ?>" class="list-group-item list-group-item-action">
                <?php echo $texto; ?>
        </a>
    <?php endforeach; ?>
</div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
