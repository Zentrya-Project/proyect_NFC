<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escanear Código QR | Auxilio NFC</title>

    <link rel="stylesheet" href="css/estilos_global.css">
    <link rel="stylesheet" href="css/encabezado.css">
    <link rel="stylesheet" href="css/escanear_qr.css">
    <link rel="stylesheet" href="css/pie_pagina.css">

    <!-- Librería de lector de código QR por cámara -->
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>
<body>

    <?php include 'apartados/encabezado.php'; ?>

    <main class="seccion-escaner">
        <div class="contenedor">
            <div class="tarjeta-escaner animar-fade-up">
                <div class="encabezado-escaner">
                    <h2>📷 Escáner de Código QR</h2>
                    <p>Apunta con la cámara de tu teléfono o computadora al código QR impreso en la pulsera del adulto mayor para acceder de inmediato a la ficha de auxilio.</p>
                </div>

                <div class="contenedor-camara">
                    <div id="reader"></div>
                </div>

                <div class="instrucciones-escaner">
                    <p>💡 <strong>¿No funciona la cámara?</strong> También puedes acceder ingresando la dirección manualmente o probando la <a href="emergencia.php?id=demo">Ficha de Demostración</a>.</p>
                </div>
            </div>
        </div>
    </main>

    <?php include 'apartados/pie_pagina.php'; ?>

    <script src="js/escanear_qr.js"></script>
</body>
</html>