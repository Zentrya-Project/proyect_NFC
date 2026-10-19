<?php
session_start();

// Verificar autenticación
if (!isset($_SESSION['tutor_logged_in']) || $_SESSION['tutor_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Cierre de sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

$mensaje_exito = '';

// Procesar actualización de datos de la pulsera
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Aquí se conectaría con la base de datos MySQL en producción
    $mensaje_exito = '¡Ficha médica actualizada correctamente! Los cambios se reflejarán inmediatamente al escanear la pulsera.';
}

// Datos cargados para editar
$datos_actuales = [
    'id_pulsera' => $_SESSION['id_pulsera'] ?? 'NFC-98231',
    'nombre' => 'Don Juan Pérez Martínez',
    'edad' => 74,
    'tipo_sangre' => 'O+',
    'condicion' => 'Alzheimer Leve / Hipertensión Arterial',
    'alergias' => 'Penicilina, Sulfamidas',
    'medicamentos' => 'Donepezilo 10mg (Por las mañanas), Losartán 50mg (Por las noches)',
    'tutor_nombre' => 'María Pérez Martínez (Hija)',
    'tutor_telefono' => '+524811234567',
    'indicaciones' => 'Si se encuentra desorientado o asustado, háblele con voz pausada por su nombre, manténgalo en la sombra y contacte a su familiar inmediatamente.'
];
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
                    <p>Bienvenido/a, <strong><?php echo htmlspecialchars($_SESSION['tutor_nombre']); ?></strong> | Pulsera Vinculada: <code><?php echo htmlspecialchars($datos_actuales['id_pulsera']); ?></code></p>
                </div>
                <div class="acciones-cabecera-panel">
                    <a href="emergencia.php?id=demo" target="_blank" class="boton-vista-previa">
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
                            <input type="number" name="edad" value="<?php echo $datos_actuales['edad']; ?>" required>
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