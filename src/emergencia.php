<?php
// Simulación de registros de pulseras / base de datos
$pacientes = [
    'demo' => [
        'id_pulsera' => 'NFC-98231',
        'nombre' => 'Don Juan Pérez Martínez',
        'edad' => 74,
        'foto' => 'https://ui-avatars.com/api/?name=Juan+Perez&background=00b4d8&color=060d17&size=160',
        'condicion' => 'Alzheimer Leve / Hipertensión Arterial',
        'alergias' => 'Penicilina, Sulfamidas',
        'medicamentos' => 'Donepezilo 10mg (Por las mañanas), Losartán 50mg (Por las noches)',
        'tipo_sangre' => 'O+',
        'tutor_nombre' => 'María Pérez Martínez (Hija)',
        'tutor_telefono' => '+524811234567',
        'indicaciones' => 'Si se encuentra desorientado o asustado, háblele con voz pausada por su nombre, manténgalo en la sombra y contacte a su familiar inmediatamente.'
    ]
];

// Captura del ID enviado por la pulsera al ser escaneada
$id_paciente = $_GET['id'] ?? 'demo';
$paciente = $pacientes[$id_paciente] ?? $pacientes['demo'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ficha Médica de Auxilio | Auxilio NFC</title>

    <!-- Hojas de estilo en sus carpetas correspondientes -->
    <link rel="stylesheet" href="css/estilos_global.css">
    <link rel="stylesheet" href="css/encabezado.css">
    <link rel="stylesheet" href="css/emergencia.css">
    <link rel="stylesheet" href="css/pie_pagina.css">

    <!-- Scripts JavaScript -->
    <script src="js/js_global.js" defer></script>
    <script src="js/llamada_emergencia.js" defer></script>
</head>
<body>

    <?php 
    if (file_exists('apartados/encabezado.php')) {
        include 'apartados/encabezado.php';
    }
    ?>

    <main class="seccion-emergencia">
        <div class="contenedor">
            
            <?php if ($paciente): ?>
                <div class="tarjeta-emergencia animar-fade-up">
                    
                    <!-- BANNER SUPERIOR DE ALERTA MÉDICA -->
                    <div class="alerta-cabecera">
                        <span class="icono-alerta">⚠️</span>
                        <div>
                            <h2>PERSONA QUE REQUIERE ASISTENCIA</h2>
                            <p>Esta ficha contiene información médica crítica de auxilio inmediato.</p>
                        </div>
                    </div>

                    <!-- DATOS IDENTIFICADORES DEL PACIENTE -->
                    <div class="perfil-paciente">
                        <img src="<?php echo htmlspecialchars($paciente['foto']); ?>" alt="Fotografía del adulto mayor" class="foto-paciente">
                        <div class="datos-principales">
                            <h1><?php echo htmlspecialchars($paciente['nombre']); ?></h1>
                            <div class="etiquetas-paciente">
                                <span class="badge-edad"><?php echo $paciente['edad']; ?> Años</span>
                                <span class="badge-sangre">Tipo de Sangre: <?php echo htmlspecialchars($paciente['tipo_sangre']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- BOTONES DE LLAMADA TÁCTIL DIRECTA -->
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
                                <small>Emergencias / Cruz Roja / Protección Civil</small>
                            </div>
                        </a>
                    </div>

                    <!-- INFORMACIÓN MÉDICA Y DE CUIDADOS -->
                    <div class="detalles-medicos">
                        <div class="bloque-info">
                            <h3>🧠 Padecimientos / Condición Médica</h3>
                            <p><?php echo htmlspecialchars($paciente['condicion']); ?></p>
                        </div>

                        <div class="bloque-info alerta-roja">
                            <h3>🚫 Alergias Conocidas</h3>
                            <p><?php echo htmlspecialchars($paciente['alergias']); ?></p>
                        </div>

                        <div class="bloque-info">
                            <h3>💊 Medicamentos y Dosis Habituales</h3>
                            <p><?php echo htmlspecialchars($paciente['medicamentos']); ?></p>
                        </div>

                        <div class="bloque-info">
                            <h3>📋 Indicaciones Especiales de Trato</h3>
                            <p><?php echo htmlspecialchars($paciente['indicaciones']); ?></p>
                        </div>
                    </div>

                    <div class="pie-tarjeta-emergencia">
                        <small>ID Dispositivo NFC: <strong><?php echo htmlspecialchars($paciente['id_pulsera']); ?></strong> | TecNM Campus Ciudad Valles</small>
                    </div>

                </div>
            <?php else: ?>
                <div class="tarjeta-error animar-fade-up">
                    <h2>❌ Pulsera no registrada</h2>
                    <p>El código de la pulsera no coincide con ninguna ficha activa en el sistema de auxilio.</p>
                    <a href="index.php" class="boton-volver">Regresar a la Página Principal</a>
                </div>
            <?php endif; ?>

        </div>
    </main>

    <?php 
    if (file_exists('apartados/pie_pagina.php')) {
        include 'apartados/pie_pagina.php';
    }
    ?>

</body>
</html>