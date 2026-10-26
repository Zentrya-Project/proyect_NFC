<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (file_exists(__DIR__ . '/conexion.php')) {
    require_once __DIR__ . '/conexion.php';
}

$registros = [];
$error_conexion = false;

// Consultar todos los tutores y sus pacientes vinculados
if (isset($pdo) && $pdo !== null) {
    try {
        $query = "
            SELECT 
                t.id AS tutor_id,
                t.nombre AS tutor_nombre,
                t.correo AS tutor_correo,
                t.telefono AS tutor_telefono,
                t.creado_en AS fecha_registro,
                p.id_pulsera,
                p.nombre AS paciente_nombre,
                p.edad AS paciente_edad,
                p.condicion
            FROM tutores t
            LEFT JOIN pacientes p ON t.id = p.tutor_id
            ORDER BY t.id DESC
        ";
        $stmt = $pdo->query($query);
        $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        $error_conexion = $e->getMessage();
    }
} else {
    // Registro de muestra en caso de estar en modo simulación local sin MySQL
    $registros = [
        [
            'tutor_id' => 1,
            'tutor_nombre' => $_SESSION['tutor_nombre'] ?? 'María Pérez Martínez',
            'tutor_correo' => $_SESSION['tutor_correo'] ?? 'tutor@ejemplo.com',
            'tutor_telefono' => '+524811234567',
            'fecha_registro' => date('Y-m-d H:i:s'),
            'id_pulsera' => $_SESSION['id_pulsera'] ?? 'NFC-98231',
            'paciente_nombre' => 'Don Juan Pérez Martínez',
            'paciente_edad' => 74,
            'condicion' => 'Alzheimer Leve / Hipertensión'
        ]
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor de Base de Datos | Auxilio NFC</title>

    <link rel="stylesheet" href="css/estilos_global.css?v=1.4">
    <link rel="stylesheet" href="css/encabezado.css?v=1.4">
    <link rel="stylesheet" href="css/pie_pagina.css?v=1.4">

    <style>
        .seccion-admin {
            padding: 3rem 0;
            background: linear-gradient(180deg, var(--fondo-cuerpo) 0%, #071324 100%);
            min-height: 80vh;
        }
        .cabecera-admin {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .btn-recargar {
            background-color: var(--primario);
            color: var(--fondo-cuerpo);
            padding: 0.6rem 1.2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            transition: var(--transicion);
        }
        .btn-recargar:hover {
            background-color: var(--primario-hover);
            color: #ffffff;
        }
        .contenedor-tabla {
            background-color: var(--superficie);
            border: 1px solid var(--borde);
            border-radius: var(--radio-lg);
            padding: 1.5rem;
            overflow-x: auto;
            box-shadow: var(--sombra-sm);
        }
        .tabla-registros {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
            color: var(--texto-principal);
        }
        .tabla-registros th {
            background-color: #071324;
            color: var(--secundario);
            padding: 1rem;
            border-bottom: 2px solid var(--borde);
            white-space: nowrap;
        }
        .tabla-registros td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid var(--borde);
            vertical-align: middle;
        }
        .tabla-registros tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }
        .badge-pulsera {
            background: rgba(0, 180, 216, 0.15);
            color: var(--primario);
            padding: 0.2rem 0.6rem;
            border-radius: 4px;
            font-weight: 700;
            font-family: monospace;
        }
        .btn-ver-sos {
            color: var(--primario);
            text-decoration: underline;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <?php 
    if (file_exists('apartados/encabezado.php')) {
        include 'apartados/encabezado.php';
    }
    ?>

    <main class="seccion-admin">
        <div class="contenedor">
            
            <div class="cabecera-admin">
                <div>
                    <h1>📊 Monitor de Registros y Pulseras</h1>
                    <p>Tabla de verificación directa de la base de datos MySQL.</p>
                </div>
                <a href="admin.php" class="btn-recargar">🔄 Recargar Tabla</a>
            </div>

            <?php if ($error_conexion): ?>
                <div style="background-color: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.5); color: #fca5a5; padding: 1rem; border-radius: var(--radio-sm); margin-bottom: 1.5rem;">
                    ⚠️ Error al consultar la base de datos: <strong><?php echo htmlspecialchars($error_conexion); ?></strong>
                </div>
            <?php endif; ?>

            <div class="contenedor-tabla">
                <table class="tabla-registros">
                    <thead>
                        <tr>
                            <th>ID Tutor</th>
                            <th>Tutor / Cuidador</th>
                            <th>Correo Electrónico</th>
                            <th>Teléfono</th>
                            <th>ID Pulsera</th>
                            <th>Paciente Asignado</th>
                            <th>Diagnóstico / Condición</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($registros)): ?>
                            <?php foreach ($registros as $row): ?>
                                <tr>
                                    <td><strong>#<?php echo htmlspecialchars($row['tutor_id']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($row['tutor_nombre'] ?? 'Sin Registro'); ?></td>
                                    <td><?php echo htmlspecialchars($row['tutor_correo'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($row['tutor_telefono'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="badge-pulsera">
                                            <?php echo htmlspecialchars($row['id_pulsera'] ?? 'SIN PULSERA'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if (!empty($row['paciente_nombre'])): ?>
                                            <?php echo htmlspecialchars($row['paciente_nombre']); ?> (<?php echo $row['paciente_edad']; ?> años)
                                        <?php else: ?>
                                            <em style="color: var(--texto-atenuado);">Sin paciente</em>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($row['condicion'] ?? 'N/A'); ?></td>
                                    <td>
                                        <?php if (!empty($row['id_pulsera'])): ?>
                                            <a href="emergencia.php?id=<?php echo urlencode($row['id_pulsera']); ?>" target="_blank" class="btn-ver-sos">
                                                👁️ Ficha S.O.S.
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center; color: var(--texto-atenuado); padding: 2rem;">
                                    No hay registros guardados en la base de datos aún.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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