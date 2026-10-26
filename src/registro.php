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
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = strtolower(trim($_POST['correo'] ?? ''));
    $telefono = trim($_POST['telefono'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Generar un ID de pulsera único si el usuario no escribe uno
    $id_pulsera_input = strtoupper(trim($_POST['id_pulsera'] ?? ''));
    $id_pulsera = !empty($id_pulsera_input) ? $id_pulsera_input : 'NFC-' . rand(10000, 99999);

    if (empty($nombre) || empty($correo) || empty($password) || empty($telefono)) {
        $error = 'Por favor, completa todos los campos obligatorios.';
    } else {
        $registrado = false;
        $tutor_id = null;

        // 1. Registro Real en MySQL
        if (isset($pdo) && $pdo !== null) {
            try {
                // Verificar si el correo ya existe
                $stmtCheck = $pdo->prepare("SELECT id FROM tutores WHERE LOWER(correo) = :correo LIMIT 1");
                $stmtCheck->execute(['correo' => $correo]);

                if ($stmtCheck->fetch()) {
                    $error = 'El correo ya está registrado. Intenta iniciar sesión.';
                } else {
                    // Insertar nuevo tutor (autoincrementa ID automáticamente)
                    $stmtIns = $pdo->prepare("INSERT INTO tutores (nombre, correo, password, telefono) VALUES (:nombre, :correo, :password, :telefono)");
                    $stmtIns->execute([
                        'nombre' => $nombre,
                        'correo' => $correo,
                        'password' => $password,
                        'telefono' => $telefono
                    ]);

                    $tutor_id = $pdo->lastInsertId();

                    // Insertar paciente vinculado con su propio ID de pulsera
                    $stmtPac = $pdo->prepare("INSERT INTO pacientes (id_pulsera, tutor_id, nombre, edad, tipo_sangre, condicion, alergias, medicamentos, indicaciones) 
                        VALUES (:id_pulsera, :tutor_id, 'Paciente de " . addslashes($nombre) . "', 70, 'O+', 'Diagnóstico por registrar', 'Ninguna', 'Ninguno', 'Contactar al tutor en caso de desorientación')");
                    $stmtPac->execute([
                        'id_pulsera' => $id_pulsera,
                        'tutor_id' => $tutor_id
                    ]);

                    $registrado = true;
                }
            } catch (Exception $e) {
                $error = 'Error en la base de datos: ' . $e->getMessage();
            }
        } else {
            // 2. Registro Simulado (Si aún no se ha importado bd_pulseras.sql en MySQL)
            $registrado = true;
            $tutor_id = rand(10, 99);
        }

        if ($registrado) {
            $_SESSION['tutor_logged_in'] = true;
            $_SESSION['tutor_id'] = $tutor_id;
            $_SESSION['tutor_nombre'] = $nombre;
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
    <title>Registro de Tutor | Auxilio NFC</title>

    <link rel="stylesheet" href="css/estilos_global.css?v=1.5">
    <link rel="stylesheet" href="css/encabezado.css?v=1.5">
    <link rel="stylesheet" href="css/login.css?v=1.5">
    <link rel="stylesheet" href="css/pie_pagina.css?v=1.5">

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
                    <h2>📝 Crear Cuenta de Tutor</h2>
                    <p>Registra tus datos como cuidador para vincular y administrar una nueva pulsera NFC.</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div style="background-color: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.5); color: #fca5a5; padding: 0.8rem 1rem; border-radius: var(--radio-sm); font-size: 0.88rem; margin-bottom: 1.2rem; text-align: center;">
                        ⚠️ <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <form action="registro.php" method="POST" class="form-login">
                    <div class="grupo-input">
                        <label for="nombre">Nombre Completo del Tutor:</label>
                        <input type="text" id="nombre" name="nombre" placeholder="Ej. Carlos Gómez" required value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
                    </div>

                    <div class="grupo-input">
                        <label for="correo">Correo Electrónico:</label>
                        <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required value="<?php echo htmlspecialchars($_POST['correo'] ?? ''); ?>">
                    </div>

                    <div class="grupo-input">
                        <label for="telefono">Teléfono de Contacto Directo:</label>
                        <input type="tel" id="telefono" name="telefono" placeholder="+524811234567" required value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>">
                    </div>

                    <div class="grupo-input">
                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                    </div>

                    <div class="grupo-input">
                        <label for="id_pulsera">ID / Código de la Pulsera NFC (Opcional):</label>
                        <input type="text" id="id_pulsera" name="id_pulsera" placeholder="Ej. NFC-<?php echo rand(10000, 99999); ?>">
                    </div>

                    <button type="submit" class="boton-ingresar">Registrar Cuenta y Continuar</button>
                </form>

                <div class="pie-login">
                    <p>¿Ya tienes una cuenta registrada? <a href="login.php">Inicia sesión aquí</a></p>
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