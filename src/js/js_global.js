document.addEventListener("DOMContentLoaded", () => {
    
    // 1. Detección del estado de conexión a internet (Alertas de señal)
    window.addEventListener("offline", () => {
        mostrarNotificacionGlobal("⚠️ Se perdió la conexión a internet. Algunas funciones pueden estar limitadas.", "advertencia");
    });

    window.addEventListener("online", () => {
        mostrarNotificacionGlobal("✅ Conexión a internet restablecida.", "exito");
    });

    // 2. Confirmación antes de cerrar sesión
    const botonCerrarSesion = document.querySelector(".btn-cerrar-sesion");
    if (botonCerrarSesion) {
        botonCerrarSesion.addEventListener("click", (e) => {
            const confirmar = window.confirm("¿Estás seguro de que deseas cerrar la sesión del panel?");
            if (!confirmar) {
                e.preventDefault();
            }
        });
    }

    // 3. Resaltar enlace de navegación activo automáticamente según la URL
    const rutaActual = window.location.pathname.split("/").pop();
    const enlacesNav = document.querySelectorAll(".enlace-nav");

    enlacesNav.forEach(enlace => {
        const href = enlace.getAttribute("href");
        if (href === rutaActual || (rutaActual === "" && href === "index.php")) {
            enlace.classList.add("activo");
        }
    });

});

/**
 * Función auxiliar para desplegar alertas temporales en pantalla
 * @param {string} mensaje 
 * @param {string} tipo - 'exito' | 'advertencia'
 */
function mostrarNotificacionGlobal(mensaje, tipo = "exito") {
    let contenedor = document.getElementById("notificacion-flotante");

    if (!contenedor) {
        contenedor = document.createElement("div");
        contenedor.id = "notificacion-flotante";
        contenedor.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 600;
            z-index: 9999;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            transition: all 0.3s ease;
        `;
        document.body.appendChild(contenedor);
    }

    contenedor.style.backgroundColor = tipo === "advertencia" ? "#dc2626" : "#16a34a";
    contenedor.textContent = mensaje;
    contenedor.style.display = "block";

    setTimeout(() => {
        contenedor.style.display = "none";
    }, 4000);
}