<?php
session_start();
// ejemplo de datos si no existe (para pruebas locales)
/*if(!isset($_SESSION['id_mesero'])){
  // quitar esto en producción; solo para pruebas locales
    $_SESSION['id_mesero']='M01';
    $_SESSION['nombre_mesero']='Ian Casillas';
    $_SESSION['mesas']='Mesa 3, Mesa 4';
}*/

$nombre = htmlspecialchars($_SESSION['nombre_mesero']);
$id = htmlspecialchars($_SESSION['id_mesero']);
$mesas = htmlspecialchars($_SESSION['mesas']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cuenta - Hana No Niwa</title>
    <link rel="stylesheet" href="../css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header class="header"><h1>Hana No Niwa</h1></header>
    <main class="main">
    <section class="profile-card" style="max-width:720px;margin:0 auto;background:var(--card-bg);padding:18px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,0.08)">
    <h2 class="section-title">Mi Cuenta</h2>
        <div style="display:flex;gap:18px;align-items:center">
            <div style="width:96px;height:96px;border-radius:50%;background:var(--p2);display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--g1)">
                <?php echo strtoupper(substr($nombre,0,1)); ?>
            </div>
        <div>
        <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
            <p><strong>ID de mesero:</strong> <?php echo $id; ?></p>
            <p><strong>Mesas asignadas:</strong> <?php echo $mesas; ?></p>
        </div>
        </div>
        <div style="margin-top:14px;display:flex;gap:8px">
            <a href="../html/pagina_principal.php" class="btn">Volver</a>
            <a href="../index.html" class="btn secondary">Cerrar sesión</a>
        </div>
        </section>
    </main>
    <!-- FOOTER FIJO -->
    <footer class="footer">
        <div class="nav-item" onclick="window.location.href='../html/pagina_principal.php'">
            <i class="fa-solid fa-house"></i>
            <span>Inicio</span>
        </div>
        <div class="nav-item active" onclick="window.location.href='cuenta.php'">
            <i class="fa-solid fa-user"></i>
            <span>Cuenta</span>
        </div>
        <div class="nav-item" onclick="window.location.href='../html/carrito.php'">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>Pedidos</span>
        </div>

        <div class="nav-item menu-acciones" onclick="menu.hidden^=1">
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
