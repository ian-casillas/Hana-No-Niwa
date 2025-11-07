<?php
session_start();

// Mostrar errores durante pruebas (puedes quitar esto en producción)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexión a la base de datos
$servidor = "localhost";
$usuario = "root";
$password = "";
$db = "restaurante";

$conn = new mysqli($servidor, $usuario, $password, $db);
if ($conn->connect_error) {
    die("Error al conectar con la base de datos: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// Recolectar variables del formulario
$nombre_mesero = trim($_POST['nombre_mesero'] ?? '');
$matricula = trim($_POST['matricula'] ?? '');
$id_mesero = trim($_POST['id_mesero'] ?? '');

if (empty($id_mesero) || empty($matricula)) {
    echo "<script>
        alert('Por favor, completa todos los campos.');
        window.location.href = '../html/inicio_sesion.html';
    </script>";
    exit();
}

// Buscar al mesero por su ID
$sql = "SELECT id_mesero, nombre_mesero, matricula, mesas FROM meseros WHERE id_mesero = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_mesero);
$stmt->execute();
$resultado = $stmt->get_result();

// Validar si existe el mesero
if ($resultado->num_rows > 0) {
    $row = $resultado->fetch_assoc();

    // Comparar matrícula (como contraseña simple)
    if ($matricula === $row['matricula']) {
        // Guardar toda la info en la sesión
        $_SESSION['loggedin'] = true;
        $_SESSION['id_mesero'] = $row['id_mesero'];
        $_SESSION['nombre_mesero'] = $row['nombre_mesero'];
        $_SESSION['mesas'] = $row['mesas'];  // ✅ ahora también guarda las mesas asignadas

        // Redirigir al menú principal
        header("Location: ../html/pagina_principal.php");
        exit();
    } else {
        echo "<script>
            alert('La matrícula ingresada es incorrecta.');
            window.location.href = '../html/inicio_sesion.html?error=matricula_incorrecta';
        </script>";
        exit();
    }
} else {
    echo "<script>
        alert('Mesero no encontrado. Verifica tu ID.');
        window.location.href = '../html/inicio_sesion.html?error=mesero_no_encontrado';
    </script>";
    exit();
}

// Cerrar conexión
$stmt->close();
$conn->close();
?>
