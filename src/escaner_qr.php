<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escanear Código QR | Auxilio NFC</title>

    <!-- Hojas de estilo en su carpeta correspondiente -->
    <link rel="stylesheet" href="css/estilos_global.css">
    <link rel="stylesheet" href="css/encabezado.css">
    <link rel="stylesheet" href="css/escanear_qr.css">
    <link rel="stylesheet" href="css/pie_pagina.css">

    <!-- Librería externa y scripts JavaScript -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script src="js/js_global.js" defer></script>
    <script src="js/escanear_qr.js" defer></script>
</head>
<body>

    <?php 
    if (file_exists('apartados/encabezado.php')) {
        include 'apartados/encabezado.php';
    }
    ?>

    <main class="seccion-escaner">
        <div class="contenedor">
            <div class="caja-escaner-qr animar-fade-up">
                <h2>📷 Escáner de Resguardo QR</h2>
                <p>Otorga permisos de cámara y apunta directamente al código impreso en la pulsera.</p>
                
                <div id="lector-qr"></div>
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