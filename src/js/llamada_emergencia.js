document.addEventListener("DOMContentLoaded", () => {
    // Seleccionar todos los botones de llamada en la ficha de emergencia
    const botonesLlamada = document.querySelectorAll(".btn-llamada");

    botonesLlamada.forEach(boton => {
        boton.addEventListener("click", (evento) => {
            const es911 = boton.classList.contains("emergencia-911");
            const mensajeConfirmacion = es911
                ? "¿Deseas realizar una llamada de emergencia directa al 911?"
                : "¿Deseas llamar inmediatamente al tutor responsable del adulto mayor?";

            // Confirmación visual rápida antes de ejecutar la llamada telefónica
            const confirmar = window.confirm(mensajeConfirmacion);

            if (!confirmar) {
                // Cancelar la acción si el usuario presiona "Cancelar"
                evento.preventDefault();
            } else {
                console.log(`Llamada iniciada desde Ficha Médica: ${es911 ? '911 Emergencias' : 'Tutor Responsable'}`);
            }
        });
    });
});