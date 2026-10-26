<?php
// Módulo opcional de conexión a la base de datos MySQL
if (file_exists(__DIR__ . '/conexion.php')) {
    require_once __DIR__ . '/conexion.php';
}

// Captura del ID directo enviado por la pulsera NFC o código QR
$id_paciente_raw = $_GET['id'] ?? 'demo';
$id_paciente = strtolower(trim($id_paciente_raw));
$paciente = null;

// 1. BÚSQUEDA EN BASE DE DATOS REAL (Si la conexión a MySQL está activa)
if (isset($pdo) && $pdo && $id_paciente) {
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, t.nombre AS tutor_nombre, t.telefono AS tutor_telefono 
            FROM pacientes p 
            JOIN tutores t ON p.tutor_id = t.id 
            WHERE LOWER(p.id_pulsera) = :id
        ");
        $stmt->execute(['id' => $id_paciente]);
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $paciente = null;
    }
}

// 2. REGISTRO DE DEMOSTRACIÓN (Fallback local si no hay base de datos conectada)
if (!$paciente && ($id_paciente === 'demo' || $id_paciente === 'nfc-98231')) {
    $paciente = [
        'id_pulsera' => 'NFC-98231',
        'nombre' => 'Don Juan Pérez Martínez',
        'edad' => 70,
        'tipo_sangre' => 'O+',
        'foto' => 'https://ui-avatars.com/api/?name=Juan+Perez&background=00b4d8&color=060d17&size=150',
        'condicion' => 'Alzheimer Leve / Hipertensión',
        'alergias' => 'Penicilina, Sulfa',
        'medicamentos' => 'Donepezilo 10mg (Mañana), Losartán 50mg (Noche)',
        'tutor_nombre' => 'Nicolas Pérez (Hijo)',
        'tutor_telefono' => '+524813310661',
        'indicaciones' => 'Si se encuentra desorientado, hablarle con voz pausada y mantenerlo en la sombra.'
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S.O.S. | <?php echo htmlspecialchars($paciente['nombre'] ?? 'Ficha de Auxilio'); ?></title>
    
    <!-- Hojas de estilo globales y específicas de emergencia (sin menú ni footer) -->
    <link rel="stylesheet" href="css/estilos_global.css">
    <link rel="stylesheet" href="css/emergencia.css">
</head>
<body>

    <main class="seccion-emergencia">
        <div class="contenedor">
            
            <?php if ($paciente): ?>
                <div class="tarjeta-emergencia animar-fade-up">
                    
                    <!-- Encabezado de Alerta -->
                    <div class="alerta-cabecera">
                        <span class="icono-alerta">⚠️</span>
                        <div>
                            <h2>FICHA DE AUXILIO INMEDIATO</h2>
                            <p>Persona desorientada o requiere asistencia</p>
                        </div>
                    </div>

                    <!-- Datos del Paciente -->
                    <div class="perfil-paciente">
                        <img src="<?php echo htmlspecialchars($paciente['foto']); ?>" alt="Foto de Paciente" class="foto-paciente">
                        <div class="datos-principales">
                            <h1><?php echo htmlspecialchars($paciente['nombre']); ?></h1>
                            <span class="badge-edad"><?php echo $paciente['edad']; ?> Años</span>
                            <span class="badge-sangre">Tipo: <?php echo htmlspecialchars($paciente['tipo_sangre']); ?></span>
                        </div>
                    </div>

                    <!-- Botones de Acción Telefónica Directa -->
                    <div class="acciones-llamada">
                        <a href="tel:<?php echo htmlspecialchars($paciente['tutor_telefono']); ?>" class="btn-llamada tutor">
                            <span class="icono-btn">📞</span>
                            <div>
                                <strong>Llamar al Tutor Responsable</strong>
                                <small><?php echo htmlspecialchars($paciente['tutor_nombre']); ?></small>
                            </div>
                        </a>
                        <a href="tel:911" class="btn-llamada emergencia-911">
                            <span class="icono-btn">🚨</span>
                            <div>
                                <strong>Llamar al 911</strong>
                                <small>Emergencias médicas</small>
                            </div>
                        </a>
                    </div>

                    <!-- Historial y Cuidados Médicos -->
                    <div class="detalles-medicos">
                        <div class="bloque-info">
                            <h3>🧠 Condición Médica</h3>
                            <p><?php echo htmlspecialchars($paciente['condicion']); ?></p>
                        </div>

                        <div class="bloque-info alerta-roja">
                            <h3>🚫 Alergias Conocidas</h3>
                            <p><?php echo htmlspecialchars($paciente['alergias']); ?></p>
                        </div>

                        <div class="bloque-info">
                            <h3>💊 Medicación Habitual</h3>
                            <p><?php echo htmlspecialchars($paciente['medicamentos']); ?></p>
                        </div>

                        <div class="bloque-info">
                            <h3>📋 Indicaciones Especiales</h3>
                            <p><?php echo htmlspecialchars($paciente['indicaciones']); ?></p>
                        </div>
                    </div>

                    <div style="text-align: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid var(--borde); font-size: 0.8rem; color: var(--texto-atenuado);">
                        ID Dispositivo NFC: <strong><?php echo htmlspecialchars($paciente['id_pulsera'] ?? 'NFC-98231'); ?></strong> | TecNM Ciudad Valles
                    </div>

                </div>
            <?php else: ?>
                <div class="tarjeta-error animar-fade-up">
                    <h2>❌ Pulsera no encontrada</h2>
                    <p>El identificador <code><?php echo htmlspecialchars($id_paciente_raw); ?></code> no coincide con ningún registro activo en el sistema.</p>
                </div>
            <?php endif; ?>

        </div>
    </main>

</body>
</html>