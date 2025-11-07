<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Carrito - Hana No Niwa</title>
    <link rel="stylesheet" href="../css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&family=Roboto:wght@400;700&display=swap"
        rel="stylesheet">
        <!-- Debug (puedes quitarlo cuando funcione) -->
    <?php
    session_start();
    if (!isset($_SESSION['loggedin'])) {
        header("Location: ../inicio_sesion.php");
        exit();
    }
    $id_mesero = $_SESSION['id_mesero'] ?? null;
    $nombre_mesero = $_SESSION['nombre_mesero'] ?? null;
    ?>

    <!-- Pasar variables de PHP a JS -->
    <script>
        window.id_mesero = "<?php echo htmlspecialchars($id_mesero); ?>";
        window.nombre_mesero = "<?php echo htmlspecialchars($nombre_mesero); ?>";
    </script>

    <!-- Debug (puedes quitarlo cuando funcione) -->
    <?php
    echo "<!-- DEBUG: id_mesero={$id_mesero} | nombre_mesero={$nombre_mesero} -->";
    ?>
</head>

<body>
    <header class="header">
        <h1>Hana No Niwa</h1>
    </header>
    <main class="main" style="max-width:900px;margin:0 auto">
        <h2 class="section-title">Carrito</h2>
        <div id="cart-list"></div>

        <div style="margin-top:18px;display:flex;gap:12px;align-items:center">
            <label style="font-weight:700">Número de mesa:</label>
            <input id="mesa" type="text" placeholder="ej. Mesa 3"
                style="padding:8px;border-radius:8px;border:1px solid #ddd">
            <label style="font-weight:700">Ubicación:</label>
            <input id="ubicacion" type="text" placeholder="Restaurante/Salón"
                style="padding:8px;border-radius:8px;border:1px solid #ddd">
        </div>

        <div style="margin-top:12px;display:flex;justify-content:space-between;align-items:center">
            <div><strong>Total: $<span id="total">0.00</span></strong></div>
            <div>
                <button id="clear" class="btn secondary">Vaciar</button>
                <button id="generate" class="btn">Generar ticket</button>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="nav-item" onclick="window.location.href='pagina_principal.php'">
            <i class="fa-solid fa-house"></i>
            <span>Inicio</span>
        </div>
        <div class="nav-item" onclick="window.location.href='../php/cuenta.php'">
            <i class="fa-solid fa-user"></i>
            <span>Cuenta</span>
        </div>
        <div class="nav-item active" onclick="window.location.href='carrito.php'">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>Pedidos</span>
        </div>

        <div class="nav-item menu-acciones" onclick="menu.hidden^=1">
                <i class="fa-solid fa-ellipsis-vertical"></i>
                <span>Acciones</span>
                <ul id="menu" hidden>
                <li><a href="../php/historial.php">Historial</a></li>
                <li><a href="../php/borrar.php">Borrar pedido</a></li>
                <li><a href="../php/admin.php">ADMIN</a></li>
                </ul>     
        </div>
    </footer>
    <script src="../js/carrito.js"></script>
</body>

</html>