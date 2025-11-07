<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: inicio_sesion.html");
    exit();
}

include 'conexion.php';

$id_mesero = $_SESSION['id_mesero'] ?? null;
$nombre_mesero = $_SESSION['nombre_mesero'] ?? null;

if (!$id_mesero) {
    echo "<p>Error: sesión de mesero no válida.</p>";
    exit();
}

// Si se ha enviado un ID para eliminar
if (isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);

    // Obtener ruta del ticket para borrarlo del sistema
    $stmt_ticket = $conn->prepare("SELECT ticket_path FROM orders WHERE id = ?");
    $stmt_ticket->bind_param("i", $delete_id);
    $stmt_ticket->execute();
    $result_ticket = $stmt_ticket->get_result();
    if ($row = $result_ticket->fetch_assoc()) {
        $ticket_path = "../" . $row['ticket_path'];
        if (file_exists($ticket_path)) {
            unlink($ticket_path);
        }
    }

    // Eliminar los productos primero
    $conn->query("DELETE FROM order_items WHERE order_id = $delete_id");
    // Luego eliminar el pedido
    $conn->query("DELETE FROM orders WHERE id = $delete_id");

    // 🆕 === NUEVA FUNCIÓN: GENERAR ARCHIVO TXT DE AVISO ===
    $logDir = "../comandas/"; // Carpeta donde se guardan los tickets
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }

    // Nombre del archivo: PedidoEliminado_ID.txt
    $fileName = $logDir . "PedidoEliminado_" . $delete_id . ".txt";

    // Contenido del archivo
    $contenido = "==============================\n";
    $contenido .= "🗑️  PEDIDO ELIMINADO\n";
    $contenido .= "==============================\n";
    $contenido .= "ID del pedido eliminado: $delete_id\n";
    $contenido .= "Mesero: $nombre_mesero (ID: $id_mesero)\n";
    date_default_timezone_set('America/Mexico_City');
    $contenido .= "Fecha de eliminación: " . date("Y-m-d H:i:s") . "\n";
    $contenido .= "==============================\n";

    // Crear archivo de registro
    file_put_contents($fileName, $contenido);

    echo "<script>alert('Pedido eliminado correctamente.'); window.location.href='borrar.php';</script>";
    exit();
}

// Mostrar los pedidos del mesero
$query = "SELECT * FROM orders WHERE mesero_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $id_mesero);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar Pedidos</title>
    <link rel="stylesheet" href="../css/app.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .contenedor_principal {
            padding: 1rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            max-width: 1000px;
            margin: auto;
        }

        .card.pedido {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card.pedido:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        .card.pedido h3 {
            font-size: 1.5rem;
            color: var(--verde-bosque);
            margin-bottom: 0.8rem;
        }

        .card.pedido p {
            font-size: 1rem;
            color: var(--verde-oliva);
            margin: 0.3rem 0;
        }

        .tabla-detalle {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .tabla-detalle th,
        .tabla-detalle td {
            padding: 0.6rem 0.8rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 0.95rem;
            color: var(--verde-oliva);
        }

        .tabla-detalle th {
            background-color: var(--verde-suave);
            color: #fff;
            font-weight: 600;
        }

        .vacio {
            font-size: 1rem;
            color: var(--verde-bosque);
            text-align: center;
            padding: 1.5rem 0;
        }

        .btn-eliminar {
            margin-top: 1rem;
            padding: 0.7rem 1rem;
            border: none;
            border-radius: 12px;
            background-color: var(--rosa-intenso);
            color: white;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn-eliminar i {
            font-size: 1rem;
        }

        .btn-eliminar:hover {
            background-color: var(--rosa-profundo);
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            .card.pedido {
                padding: 1rem;
            }

            .tabla-detalle th,
            .tabla-detalle td {
                padding: 0.4rem 0.6rem;
                font-size: 0.9rem;
            }

            .btn-eliminar {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
<header class="header">
    <h1>Eliminar Pedidos</h1>
</header>

<main class="contenedor_principal">
    <p>Mesero: <?php echo htmlspecialchars($nombre_mesero); ?></p>
    <br><br><br>
    <?php if ($result->num_rows > 0): ?>
        <?php while ($pedido = $result->fetch_assoc()): ?>
            <div class="card pedido">
                <h3>Pedido #<?php echo $pedido['id']; ?></h3>
                <p><strong>Fecha:</strong> <?php echo $pedido['created_at']; ?></p>
                <p><strong>Mesa:</strong> <?php echo $pedido['mesa_num']; ?></p>
                <p><strong>Total:</strong> $<?php echo number_format($pedido['total'], 2); ?></p>
                <form method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este pedido?');">
                    <input type="hidden" name="delete_id" value="<?php echo $pedido['id']; ?>">
                    <button type="submit" class="btn-eliminar">
                        <i class="fa-solid fa-trash"></i> Eliminar Pedido
                    </button>
                </form>
            </div>
        <?php endwhile; ?>
        <br><br><br>
    <?php else: ?>
        <p class="vacio">No tienes pedidos para eliminar.</p>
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
