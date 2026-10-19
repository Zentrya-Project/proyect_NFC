<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Tutor | Auxilio NFC</title>

    <link rel="stylesheet" href="css/estilos_global.css">
    <link rel="stylesheet" href="css/encabezado.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/pie_pagina.css">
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
                    <h2>🔐 Acceso a Familiares / Cuidadores</h2>
                    <p>Ingresa tus credenciales para monitorear y actualizar la información de las pulseras vinculadas.</p>
                </div>

                <form action="panel.php" method="POST" class="form-login">
                    <div class="grupo-input">
                        <label for="correo">Correo Electrónico:</label>
                        <input type="email" id="correo" name="correo" placeholder="ejemplo@correo.com" required>
                    </div>

                    <div class="grupo-input">
                        <label for="password">Contraseña:</label>
                        <input type="password" id="password" name="password" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="boton-ingresar">Ingresar al Panel</button>
                </form>

                <div class="pie-login">
                    <p>¿No tienes una cuenta de tutor? <a href="registro.php">Regístrate aquí</a></p>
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