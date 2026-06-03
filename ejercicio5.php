<?php
$productos = [
    ["nombre" => "Teclado", "precio" => rand(1000, 50000)],
    ["nombre" => "Mouse", "precio" => rand(1000, 50000)],
    ["nombre" => "Monitor", "precio" => rand(1000, 50000)]
];

include 'include/header.php';
?>

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="card-title">Ejercicio 5</h1>
            <h5 class="card-subtitle mb-3 text-muted">Tabla de productos con nombre y precio</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto) { ?>
                            <tr>
                                <td><?php echo $producto['nombre']; ?></td>
                                <td><?php echo number_format($producto['precio'], 2); ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <a href="index.php" class="btn btn-secondary">Volver al inicio</a>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>
