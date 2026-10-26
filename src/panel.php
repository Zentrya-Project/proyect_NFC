<?php
session_start();

// Conexión opcional a MySQL si existe el archivo
if (file_exists(__DIR__ . '/conexion.php')) {
    require_once __DIR__ . '/conexion.php';
}

// 1. Verificar autenticación
if (!isset($_SESSION['tutor_logged_in']) || $_SESSION['tutor_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// 2. Cierre de sesión
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$mensaje_exito = '';
$error = '';
$id_pulsera = $_SESSION['id_pulsera'] ?? 'NFC-98231';

// 3. Procesar actualización de datos de la pulsera
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $edad = (int)($_POST['edad'] ?? 0);
    $tipo_sangre = trim($_POST['tipo_sangre'] ?? '');
    $tutor_nombre = trim($_POST['tutor_nombre'] ?? '');
    $tutor_telefono = trim($_POST['tutor_telefono'] ?? '');
    $condicion = trim($_POST['condicion'] ?? '');
    $alergias = trim($_POST['alergias'] ?? '');
    $medicamentos = trim($_POST['medicamentos'] ?? '');
    $indicaciones = trim($_POST['indicaciones'] ?? '');

    // Si la conexión a MySQL está activa
    if (isset($pdo) && $pdo) {
        try {
            $stmtTutor = $pdo->prepare("UPDATE tutores SET nombre = :nombre, telefono = :telefono WHERE id = :tutor_id");
            $stmtTutor->execute([
                'nombre' => $tutor_nombre,
                'telefono' => $tutor_telefono,
                'tutor_id' => $_SESSION['tutor_id'] ?? 1
            ]);

            $stmtPaciente = $pdo->prepare("
                INSERT INTO pacientes (id_pulsera, tutor_id, nombre, edad, tipo_sangre, condicion, alergias, medicamentos, indicaciones)
                VALUES (:id_pulsera, :tutor_id, :nombre, :edad, :tipo_sangre, :condicion, :alergias, :medicamentos, :indicaciones)
                ON DUPLICATE KEY UPDATE 
                    nombre = VALUES(nombre),
                    edad = VALUES(edad),
                    tipo_sangre = VALUES(tipo_sangre),
                    condicion = VALUES(condicion),
                    alergias = VALUES(alergias),
                    medicamentos = VALUES(medicamentos),
                    indicaciones = VALUES(indicaciones)
            ");
            $stmtPaciente->execute([
                'id_pulsera' => $id_pulsera,
                'tutor_id' => $_SESSION['tutor_id'] ?? 1,
                'nombre' => $nombre,
                'edad' => $edad,
                'tipo_sangre' => $tipo_sangre,
                'condicion' => $condicion,
                'alergias' => $alergias,
                'medicamentos' => $medicamentos,
                'indicaciones' => $indicaciones
            ]);

            $mensaje_exito = '¡Ficha médica actualizada correctamente! Los cambios se reflejarán inmediatamente al escanear la pulsera.';
        } catch (Exception $e) {
            $error = 'Error al actualizar: ' . $e->getMessage();
        }
    } else {
        // Modo simulación local: guardar en la sesión los cambios realizados en la prueba
        $_SESSION['tutor_nombre'] = $tutor_nombre;
        $_SESSION['datos_paciente'] = [
            'id_pulsera' => $id_pulsera,
            'nombre' => $nombre,
            'edad' => $edad,
            'tipo_sangre' => $tipo_sangre,
            'tutor_nombre' => $tutor_nombre,
            'tutor_telefono' => $tutor_telefono,
            'condicion' => $condicion,
            'alergias' => $alergias,
            'medicamentos' => $medicamentos,
            'indicaciones' => $indicaciones
        ];
        $mensaje_exito = '¡Ficha médica actualizada correctamente! Los cambios se reflejarán inmediatamente al escanear la pulsera.';
    }
}

// 4. Datos cargados para editar (Carga desde BD, de la Sesión o por defecto)
$datos_actuales = null;

if (isset($pdo) && $pdo) {
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, t.nombre AS tutor_nombre, t.telefono AS tutor_telefono 
            FROM pacientes p 
            JOIN tutores t ON p.tutor_id = t.id 
            WHERE p.id_pulsera = :id
        ");
        $stmt->execute(['id' => $id_pulsera]);
        $datos_actuales = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $datos_actuales = null;
    }
}

if (!$datos_actuales) {
    $datos_actuales = $_SESSION['datos_paciente'] ?? [
        'id_pulsera' => $id_pulsera,
        'nombre' => 'Don Juan Pérez Martínez',
        'edad' => 74,
        'tipo_sangre' => 'O+',
        'condicion' => 'Alzheimer Leve / Hipertensión Arterial',
        'alergias' => 'Penicilina, Sulfamidas',
        'medicamentos' => 'Donepezilo 10mg (Por las mañanas), Losartán 50mg (Por las noches)',
        'tutor_nombre' => $_SESSION['tutor_nombre'] ?? 'María Pérez Martínez (Hija)',
        'tutor_telefono' => '+524811234567',
        'indicaciones' => 'Si se encuentra desorientado o asustado, háblele con voz pausada por su nombre, manténgalo en la sombra y contacte a su familiar inmediatamente.'
    ];
}

$nombre_tutor_header = $_SESSION['tutor_nombre'] ?? $datos_actuales['tutor_nombre'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel del Cuidador | Auxilio NFC</title>

    <link rel="stylesheet" href="css/estilos_global.css">
    <link rel="stylesheet" href="css/encabezado.css">
    <link rel="stylesheet" href="css/panel.css">
    <link rel="stylesheet" href="css/pie_pagina.css">

    <script src="js/js_global.js" defer></script>
</head>
<body>

    <?php 
    if (file_exists('apartados/encabezado.php')) {
        include 'apartados/encabezado.php';
    }
    ?>

    <main class="seccion-panel">
        <div class="contenedor">
            
            <div class="encabezado-panel">
                <div>
                    <h1>Panel de Gestión de Ficha Médica</h1>
                    <p>Bienvenido/a, <strong><?php echo htmlspecialchars($nombre_tutor_header); ?></strong> | Pulsera Vinculada: <code><?php echo htmlspecialchars($datos_actuales['id_pulsera']); ?></code></p>
                </div>
                <div class="acciones-cabecera-panel">
                    <a href="emergencia.php?id=<?php echo urlencode($datos_actuales['id_pulsera']); ?>" target="_blank" class="boton-vista-previa">
                        👁️ Probar Vista S.O.S.
                    </a>
                    <a href="panel.php?logout=1" class="boton-cerrar-sesion">Cerrar Sesión</a>
                </div>
            </div>

            <?php if ($mensaje_exito): ?>
                <div class="alerta-exito-panel">
                    ✅ <?php echo htmlspecialchars($mensaje_exito); ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alerta-error-panel" style="background-color: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); color: #fca5a5; padding: 0.8rem 1rem; border-radius: var(--radio-sm); font-size: 0.88rem; margin-bottom: 1.2rem;">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="panel.php" method="POST" class="formulario-panel-datos">
                
                <div class="tarjeta-panel-bloque">
                    <h2>👤 Datos de Identificación del Adulto Mayor</h2>
                    <div class="grid-campos">
                        <div class="campo-grupo">
                            <label>Nombre Completo:</label>
                            <input type="text" name="nombre" value="<?php echo htmlspecialchars($datos_actuales['nombre']); ?>" required>
                        </div>
                        <div class="campo-grupo">
                            <label>Edad:</label>
                            <input type="number" name="edad" value="<?php echo htmlspecialchars($datos_actuales['edad']); ?>" required>
                        </div>
                        <div class="campo-grupo">
                            <label>Tipo de Sangre:</label>
                            <input type="text" name="tipo_sangre" value="<?php echo htmlspecialchars($datos_actuales['tipo_sangre']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="tarjeta-panel-bloque">
                    <h2>🏥 Contacto de Emergencia / Tutor Responsable</h2>
                    <div class="grid-campos">
                        <div class="campo-grupo">
                            <label>Nombre del Contacto:</label>
                            <input type="text" name="tutor_nombre" value="<?php echo htmlspecialchars($datos_actuales['tutor_nombre']); ?>" required>
                        </div>
                        <div class="campo-grupo">
                            <label>Teléfono Directo de Llamada:</label>
                            <input type="tel" name="tutor_telefono" value="<?php echo htmlspecialchars($datos_actuales['tutor_telefono']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="tarjeta-panel-bloque">
                    <h2>📋 Información Médica y Cuidados</h2>
                    <div class="campo-grupo">
                        <label>Padecimientos / Diagnóstico:</label>
                        <input type="text" name="condicion" value="<?php echo htmlspecialchars($datos_actuales['condicion']); ?>" required>
                    </div>

                    <div class="campo-grupo">
                        <label>Alergias Conocidas:</label>
                        <input type="text" name="alergias" value="<?php echo htmlspecialchars($datos_actuales['alergias']); ?>" required>
                    </div>

                    <div class="campo-grupo">
                        <label>Medicamentos y Horarios:</label>
                        <textarea name="medicamentos" rows="2" required><?php echo htmlspecialchars($datos_actuales['medicamentos']); ?></textarea>
                    </div>

                    <div class="campo-grupo">
                        <label>Indicaciones de Trato en Crisis o Desorientación:</label>
                        <textarea name="indicaciones" rows="3" required><?php echo htmlspecialchars($datos_actuales['indicaciones']); ?></textarea>
                    </div>
                </div>

                <div class="acciones-guardar-panel">
                    <button type="submit" class="boton-guardar-cambios">
                        💾 Guardar y Sincronizar en la Pulsera
                    </button>
                </div>

            </form>

        </div>
    </main>

    <?php 
    if (file_exists('apartados/pie_pagina.php')) {
        include 'apartados/pie_pagina.php';
    }
    ?>

</body>
</html>