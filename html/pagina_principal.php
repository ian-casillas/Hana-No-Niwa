<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hana No Niwa - Menú de Usuario</title>
    <link rel="stylesheet" href="../css/app.css">
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;700&family=Roboto:wght@400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <?php
    session_start();
    if (!isset($_SESSION['loggedin'])) {
        header("Location: inicio_sesion.html");
        exit();
    }
    $id_mesero = $_SESSION['id_mesero'] ?? null;
    $nombre_mesero = $_SESSION['nombre_mesero'] ?? null;
    ?>

    <!-- Pasar variables de PHP a JS -->
    <script>
        window.meseroId = "<?php echo htmlspecialchars($id_mesero); ?>";
        window.meseroNombre = "<?php echo htmlspecialchars($nombre_mesero); ?>";
    </script>

    <!-- Debug (puedes quitarlo cuando funcione) -->
    <?php
    echo "<!-- DEBUG: id_mesero={$id_mesero} | nombre_mesero={$nombre_mesero} -->";
    ?>

    <script src="../js/carrito.js" defer></script>
</head>

<body>
    <!-- HEADER -->
    <header class="header">
        <div class="overlay"></div>
        <h1>Hana No Niwa</h1>
    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="contenedor_principal">
        <h2 class="titulo_menu">Menú</h2>

        <!-- SECCIÓN PLATILLOS -->
        <section id="platillos">
            <h3>Platillos</h3>
            <div class="contenedor_categoria">
                <div class="card">
                    <img src="../img/entradas.jpeg" alt="Entradas">
                    <button><a href="entradas.html">Entradas</a></button>
                </div>
                <div class="card">
                    <img src="../img/platillos_fuertes.jpg" alt="Platillos fuertes">
                    <button><a href="platillos_fuertes.html">Platillos fuertes</a></button>
                </div>
                <div class="card">
                    <img src="../img/postres.jpg" alt="Postres">
                    <button><a href="postres.html">Postres</a></button>
                </div>
            </div>
        </section>

        <!-- SECCIÓN BARRAS -->
        <section id="barras">
            <h3>Barras</h3>
            <div class="contenedor_categoria">
                <div class="card">
                    <img src="../img/sushis.jpeg" alt="Sushi">
                    <button><a href="sushi.html">Sushi</a></button>
                </div>
                <div class="card">
                    <img src="../img/paquetes.jpeg" alt="Paquetes">
                    <button><a href="paquetes.html">Paquetes</a></button>
                </div>
            </div>
        </section>

        <!-- SECCIÓN BEBIDAS -->
        <section id="bebidas">
            <h3>Bebidas</h3>
            <div class="contenedor_categoria">
                <div class="card">
                    <img src="../img/aguas_frescas.webp" alt="Aguas frescas">
                    <button><a href="aguas_frescas.html">Aguas frescas</a></button>
                </div>
                <div class="card">
                    <img src="../img/bebidas_alcoholicas.jpeg" alt="Bebidas con alcohol">
                    <button><a href="bebidas_con_alcohol.html">Bebidas con alcohol</a></button>
                </div>
                <div class="card">
                    <img src="../img/tradicionales.jpeg" alt="Bebidas tradicionales">
                    <button><a href="bebidas_tradicionales.html">Bebidas tradicionales</a></button>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER FIJO -->
    <footer class="footer">
        <div class="nav-item active" onclick="window.location.href='pagina_principal.php'">
            <i class="fa-solid fa-house"></i>
            <span>Inicio</span>
        </div>
        <div class="nav-item" onclick="window.location.href='../php/cuenta.php'">
            <i class="fa-solid fa-user"></i>
            <span>Cuenta</span>
        </div>
        <div class="nav-item" onclick="window.location.href='carrito.php'">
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
</body>

</html>
