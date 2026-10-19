document.addEventListener("DOMContentLoaded", () => {
    // Función que se ejecuta cuando el código QR es leído con éxito
    function onScanSuccess(decodedText, decodedResult) {
        // decodedText contiene la URL o ID leída del QR
        console.log(`Código QR detectado: ${decodedText}`);
        
        // Si el QR contiene una URL del proyecto o un ID, redirigimos
        if (decodedText.startsWith("http://") || decodedText.startsWith("https://")) {
            window.location.href = decodedText;
        } else {
            // Si solo contiene el ID de la pulsera (ej. "PULSERA123")
            window.location.href = `emergencia.php?id=${encodeURIComponent(decodedText)}`;
        }
    }

    function onScanFailure(error) {
        // Falla silenciosa durante el escaneo cuadro por cuadro
    }

    // Inicializamos el lector QR en el contenedor #reader
    let html5QrcodeScanner = new Html5QrcodeScanner(
        "reader",
        { 
            fps: 10, 
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0
        },
        /* verbose= */ false
    );

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
});