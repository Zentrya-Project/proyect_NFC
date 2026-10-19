<?php
// Simulación de base de datos de pacientes (En producción se conectará a MySQL)
$pacientes = [
    'demo' => [
        'nombre' => 'Don Juan Pérez Martínez',
        'edad' => 74,
        'foto' => 'https://ui-avatars.com/api/?name=Juan+Perez&background=00b4d8&color=060d17&size=150',
        'condicion' => 'Alzheimer Leve / Hipertensión',
        'alergias' => 'Penicilina, Sulfa',
        'medicamentos' => 'Donepezilo 10mg (Mañana), Losartán 50mg (Noche)',
        'tipo_sangre' => 'O+',
        'tutor_nombre' => 'María Pérez (Hija)',
        'tutor_telefono' => '+524811234567',
        'indicaciones' => 'Si se encuentra desorientado, hablarle con voz pausada y mantenerlo en la sombra.'
    ]
];

$id_paciente = $_GET['id'] ?? 'demo';
$paciente = $pacientes[$id_paciente] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha Médica de Emergencia | Auxilio NFC</title>
    <link rel="stylesheet" href="css/estilos_global.css">
    <link rel="stylesheet" href="css/encabezado.css">
    <link rel="stylesheet" href="css/emergencia.css">
    <link rel="stylesheet" href="css/pie_pagina.css">
</head>
<body>

    <?php include 'apartados/encabezado.php'; ?>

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

                </div>
            <?php else: ?>
                <div class="tarjeta-error animar-fade-up">
                    <h2>❌ Pulsera no encontrada</h2>
                    <p>El identificador de pulsera ingresado no coincide con ningún registro activo en el sistema.</p>
                    <a href="index.php" class="boton-volver">Regresar al Inicio</a>
                </div>
            <?php endif; ?>

        </div>
    </main>

    <?php include 'apartados/pie_pagina.php'; ?>

</body>
</html>