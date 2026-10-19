document.addEventListener("DOMContentLoaded", () => {
    // Verificar que el elemento contenedor exista en la página antes de inicializar
    const contenedorLector = document.getElementById("lector-qr");

    if (contenedorLector) {
        
        // Función que se ejecuta cuando el código QR es leído con éxito
        function alDetectarExito(decodedText, decodedResult) {
            console.log(`Código QR detectado: ${decodedText}`);
            
            // Si el QR contiene una URL directa a la ficha médica
            if (decodedText.includes("emergencia.php")) {
                window.location.href = decodedText;
            } 
            // Si es una URL externa (http/https)
            else if (decodedText.startsWith("http://") || decodedText.startsWith("https://")) {
                window.location.href = decodedText;
            } 
            // Si solo contiene el ID plano de la pulsera (ej. "NFC-98231")
            else {
                window.location.href = `emergencia.php?id=${encodeURIComponent(decodedText)}`;
            }
        }

        // Manejador silencioso de lectura cuadro por cuadro
        function alDetectarFallo(error) {
            // Se ignora el fallo continuo por fotograma mientras busca el código QR
        }

        // Configuración e inicialización del lector HTML5 QR
        const html5QrcodeScanner = new Html5QrcodeScanner(
            "lector-qr",
            { 
                fps: 10, 
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            },
            /* verbose= */ false
        );

        html5QrcodeScanner.render(alDetectarExito, alDetectarFallo);
    }
});