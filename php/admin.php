<?php
session_start();

// Si ya inició sesión, redirige
if (isset($_SESSION['admin_loggedin']) && $_SESSION['admin_loggedin'] === true) {
    header("Location: admin_Panel.php");
    exit();
}

// Verificar envío del formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    // Cambia esta contraseña por la que tú desees
    $admin_password = "hana123";

    if ($password === $admin_password) {
        $_SESSION['admin_loggedin'] = true;
        header("Location: admin_Panel.php");
        exit();
    } else {
        $error = "Contraseña incorrecta.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso de Administrador</title>
    <link rel="stylesheet" href="../css/inicio_sesion.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
    /* ======== Estilo especial para el acceso del administrador ======== */
    body.admin-page {
        background: linear-gradient(135deg, var(--rosa-claro), var(--rosa-intenso));
        min-height: 100vh;
        margin: 0;
        padding-top: 90px;
        padding-bottom: 90px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    a{
        color:#ffffff;
        text-decoration:none;
    }
    /* Contenedor del formulario */
    .admin-access {
        background-color: rgba(255, 255, 255, 0.92);
        border-radius: 25px;
        padding: 2.5rem 2rem;
        width: 90%;
        max-width: 420px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        text-align: center;
        animation: fadeIn 0.8s ease-in-out;
        z-index: 10;
    }

    .admin-access h2 {
        color: var(--verde-bosque);
        font-size: 1.8rem;
        margin-bottom: 1.5rem;
        text-shadow: 0 1px 3px rgba(0,0,0,0.15);
    }   

    .admin-access input[type="password"] {
        padding: 0.8rem;
        border-radius: 12px;
        border: 1.8px solid var(--verde-oliva);
        width: 100%;
        margin-bottom: 1.2rem;
        font-size: 1rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .admin-access input[type="password"]:focus {
        border-color: var(--verde-bosque);
        box-shadow: 0 0 8px var(--verde-suave);
    }

    .admin-access button {
        background-color: var(--verde-bosque);
        color: var(--rosa-claro);
        border: none;
        border-radius: 12px;
        padding: 0.9rem;
        font-size: 1.05rem;
        cursor: pointer;
        font-weight: 600;
        transition: background 0.3s ease, transform 0.2s ease;
        width: 100%;
    }

    .admin-access button:hover {
        background-color: var(--verde-oliva);
        transform: scale(1.04);
    }

    .admin-access .error {
        color: #ff3b3b;
        background: rgba(255, 0, 0, 0.1);
        border: 1px solid #ff7b7b;
        padding: 0.5rem;
        border-radius: 10px;
        margin-bottom: 1rem;
    }
    /* ======== Responsividad ======== */
    @media (max-width: 768px) {
    body.admin-page {
        padding-top: 70px;
        padding-bottom: 80px;
    }

    .admin-access {
        width: 95%; /* Aumenta el ancho visible */
        max-width: none; /* Permite ocupar casi todo el espacio disponible */
        padding: 2.5rem 1.8rem; /* Más espacio interior */
        margin-top: 0;
        transform: scale(1.05); /* Hace que el recuadro se vea ligeramente más grande */
    }

    .admin-access h2 {
        font-size: 1.7rem;
        margin-bottom: 1.8rem;
    }

    .admin-access input[type="password"] {
        font-size: 1.1rem;
        padding: 0.9rem;
    }

    .admin-access button {
        font-size: 1.1rem;
        padding: 1rem;
        border-radius: 14px;
    }
}
</style>

</head>
<body class="admin-page">
    <header class="header">
        <div class="overlay"></div>
        <h1>Hana No Niwa</h1>
    </header>

    <form method="POST" class="admin-access">
        <h2>Acceso de Administrador</h2>
        <?php if (!empty($error)): ?><p class="error"><?php echo $error; ?></p><?php endif; ?>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit">Ingresar</button>
        <br>
        <button><a href="../index.html">Regresar</a></button>
    </form>
</body>
</html>