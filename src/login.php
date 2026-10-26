<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (file_exists(__DIR__ . '/conexion.php')) {
    require_once __DIR__ . '/conexion.php';
}

if (isset($_SESSION['tutor_logged_in']) && $_SESSION['tutor_logged_in'] === true) {
    header("Location: panel.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = strtolower(trim($_POST['correo'] ?? ''));
    $password = trim($_POST['password'] ?? '');

    if (empty($correo) || empty($password)) {
        $error = 'Por favor, ingresa tu correo y contraseña.';
    } else {
        $autenticado = false;
        $nombre_tutor = '';
        $tutor_id = 1;
        $id_pulsera = 'NFC-98231';

        // 1. Validar en Base de Datos MySQL
        if (isset($pdo) && $pdo !== null) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM tutores WHERE LOWER(correo) = :correo LIMIT 1");
                $stmt->execute(['correo' => $correo]);
                $tutor = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($tutor) {
                    if ($password === $tutor['password'] || password_verify($password, $tutor['password'])) {
                        $autenticado = true;
                        $tutor_id = $tutor['id'];
                        $nombre_tutor = $tutor['nombre'];

                        $stmtP = $pdo->prepare("SELECT id_pulsera FROM pacientes WHERE tutor_id = :tutor_id LIMIT 1");
                        $stmtP->execute(['tutor_id' => $tutor['id']]);
                        $paciente = $stmtP->fetch(PDO::FETCH_ASSOC);
                        if ($paciente && !empty($paciente['id_pulsera'])) {
                            $id_pulsera = $paciente['id_pulsera'];
                        }
                    } else {
                        $error = 'La contraseña ingresada es incorrecta.';
                    }
                } else {
                    $error = 'Esta cuenta no existe. Por favor, crea una nueva cuenta en el enlace de registro.';
                }
            } catch (Exception $e) {
                $error = 'Error de conexión: ' . $e->getMessage();
            }
        } else {
            // 2. Modo Demo Estricto si no hay BD activa
            if ($correo === 'tutor@ejemplo.com' && $password === '123456') {
                $autenticado = true;
                $nombre_tutor = 'María Pérez Martínez';
            } else {
                $error = 'Usuario no registrado en la versión de prueba. Regístrate o usa: tutor@ejemplo.com / 123456';
            }
        }

        if ($autenticado) {
            $_SESSION['tutor_logged_in'] = true;
            $_SESSION['tutor_id'] = $tutor_id;
            $_SESSION['tutor_nombre'] = $nombre_tutor;
            $_SESSION['tutor_correo'] = $correo;
            $_SESSION['id_pulsera'] = $id_pulsera;

            header("Location: panel.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Tutor | Auxilio NFC</title>

    <link rel="stylesheet" href="css/estilos_global.css?v=1.3">
    <link rel="stylesheet" href="css/encabezado.css?v=1.3">
    <link rel="stylesheet" href="css/login.css?v=1.3">
    <link rel="stylesheet" href="css/pie_pagina.css?v=1.3">

    <script src="js/js_global.js" defer></script>
</head>
<body>

    <?php 
    if (file_exists('apartados/encabezado.php')) {
        include 'apartados/encabezado.php';
    }
    ?>

    <main class="seccion-login">
        <div class="contenedor">
            <div class="tarjeta-login animar-fade-up">
                <div class="encabezado-login">
                    <h2>🔐 Acceso a Familiares / Cuidadores</h2>
                    <p>Ingresa tus credenciales para monitorear y actualizar la información de las pulseras vinculadas.</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div style="background-color: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.5); color: #fca5a5; padding: 0.8rem 1rem; border-radius: var(--radio-sm); font-size: 0.88rem; margin-bottom: 1.2rem; text-align: center;">
                        ⚠️ <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" class="form-login">
                    <div class="grupo-input">
                        <label for="correo">Correo Electrónico:</label>
                        <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required value="<?php echo htmlspecialchars($_POST['correo'] ?? 'tutor@ejemplo.com'); ?>">
                    </div>

                    <div class="grupo-input">
                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required value="123456">
                    </div>

                    <button type="submit" class="boton-ingresar">Ingresar al Panel</button>
                </form>

                <div class="pie-login">
                    <p>¿No tienes una cuenta de tutor? <a href="registro.php">Regístrate aquí</a></p>
                </div>
            </div>
        </div>
    </main>

    <?php 
    if (file_exists('apartados/pie_pagina.php')) {
        include 'apartados/pie_pagina.php';
    }
    ?>

</body>
</html>