<?php
session_start();

// Solo el admin puede entrar
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: admin.php");
    exit();
}

include 'conexion.php';

// Cargar productos del JSON
$productosJson = file_get_contents("../data/products.json");
$productosData = json_decode($productosJson, true);
$imagenes = [];
foreach ($productosData as $p) {
    $imagenes[$p['id']] = $p['image'];
}

// Obtener estadísticas de ventas
$query = "
    SELECT 
        oi.product_id,
        oi.product_name,
        SUM(oi.qty) AS cantidad_vendida,
        SUM(oi.subtotal) AS total_generado
    FROM order_items oi
    GROUP BY oi.product_id, oi.product_name
    ORDER BY cantidad_vendida DESC
";
$result = $conn->query($query);

// Calcular el total global de ganancias
$totalGeneral = 0;
if ($result && $result->num_rows > 0) {
    $ventas = $result->fetch_all(MYSQLI_ASSOC);
    foreach ($ventas as $v) {
        $totalGeneral += $v['total_generado'];
    }
} else {
    $ventas = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="../css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        header h1{
            text-aline:left;
        }
        .stats-section {
            padding: 20px;
        }
        .stats-section h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .admin-card {
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            padding: 15px;
        }
        .admin-card img {
            width: 100px;
            height: 100px;
            border-radius: 12px;
            object-fit: cover;
            margin-right: 20px;
        }
        .admin-card .info {
            flex: 1;
            text-align: left;
        }
        .admin-card .info h3 {
            margin: 0;
            font-size: 1.2rem;
            color: #222;
        }
        .admin-card .info p {
            margin: 4px 0;
            color: #555;
        }
        .total-general {
            text-align: center;
            font-weight: bold;
            font-size: 1.3rem;
            color: #0b5;
            margin-top: 30px;
        }
        .logout-btn {
            right: 20px;
            top: 15px;
            background: #d33;
            color: #fff;
            border: none;
            padding: 8px 15px;
            border-radius: 8px;
            cursor: pointer;
        }
        .logout-btn:hover {
            background: #a00;
        }
    </style>
</head>
<body>
<header class="header">
    <h1><left>Panel de Administración</left></h1>
    <form method="POST" action="cerrar_sesion_admin.php">
        <button type="submit" class="logout-btn">Cerrar sesión</button>
    </form>
</header>

<main class="stats-section">
    <h2>Estadísticas de Ventas</h2>

    <?php if (!empty($ventas)): ?>
        <?php foreach ($ventas as $v): ?>
            <div class="admin-card">
                <img src="<?php echo htmlspecialchars($imagenes[$v['product_id']] ?? '../img/default.jpg'); ?>" alt="Producto">
                <div class="info">
                    <h3><?php echo htmlspecialchars($v['product_name']); ?></h3>
                    <p><strong>Cantidad vendida:</strong> <?php echo $v['cantidad_vendida']; ?></p>
                    <p><strong>Total generado:</strong> $<?php echo number_format($v['total_generado'], 2); ?></p>
                </div>
            </div>
        <?php endforeach; ?>
        <p class="total-general">💰 Total General: $<?php echo number_format($totalGeneral, 2); ?></p>
        <br><br><br><br><br>
    <?php else: ?>
        <p>No hay registros de ventas aún.</p>
    <?php endif; ?>
</main>

    <footer class="footer">
        <div class="nav-item" onclick="window.location.href='../html/pagina_principal.php'">
            <i class="fa-solid fa-house"></i>
            <span>Inicio</span>
        </div>
        <div class="nav-item" onclick="window.location.href='cuenta.php'">
            <i class="fa-solid fa-user"></i>
            <span>Cuenta</span>
        </div>
        <div class="nav-item" onclick="window.location.href='../html/carrito.php'">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>Pedidos</span>
        </div>

        <div class="nav-item menu-acciones active" onclick="menu.hidden^=1">
            <i class="fa-solid fa-ellipsis-vertical"></i>
            <span>Acciones</span>
            <ul id="menu" hidden>
                <li><a href="historial.php">Historial</a></li>
                <li><a href="borrar.php">Borrar pedido</a></li>
                <li><a href="admin.php">ADMIN</a></li>
            </ul>
        </div>
    </footer>
</body>
</html>
