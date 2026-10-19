<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auxilio NFC | Protección para Adultos Mayores</title>

    <!-- Hojas de estilo en su carpeta correspondiente -->
    <link rel="stylesheet" href="css/estilos_global.css">
    <link rel="stylesheet" href="css/encabezado.css">
    <link rel="stylesheet" href="css/portada.css">
    <link rel="stylesheet" href="css/pie_pagina.css">

    <!-- Scripts JavaScript en su carpeta correspondiente -->
    <script src="js/js_global.js" defer></script>
    <script src="js/portada.js" defer></script>
</head>
<body>

    <?php 
    if (file_exists('apartados/encabezado.php')) {
        include 'apartados/encabezado.php';
    }
    ?>

    <main>
        <?php 
        if (file_exists('apartados/portada.php')) {
            include 'apartados/portada.php';
        }
        ?>
    </main>

    <?php 
    if (file_exists('apartados/pie_pagina.php')) {
        include 'apartados/pie_pagina.php';
    }
    ?>

</body>
</html>