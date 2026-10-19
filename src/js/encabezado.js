document.addEventListener("DOMContentLoaded", () => {
    const encabezado = document.querySelector(".encabezado-principal");
    const botonMenu = document.querySelector(".boton-menu-movil");
    const menuNavegacion = document.querySelector(".menu-navegacion");

    // 1. Cambiar aspecto del encabezado al hacer scroll
    window.addEventListener("scroll", () => {
        if (window.scrollY > 20) {
            encabezado?.classList.add("con-sombra");
        } else {
            encabezado?.classList.remove("con-sombra");
        }
    });

    // 2. Control del menú hamburguesa para dispositivos móviles
    if (botonMenu && menuNavegacion) {
        botonMenu.addEventListener("click", () => {
            menuNavegacion.classList.toggle("activo");
            botonMenu.classList.toggle("abierto");
            
            // Prevenir o permitir el scroll del cuerpo según esté abierto el menú
            const menuAbierto = menuNavegacion.classList.contains("activo");
            document.body.style.overflow = menuAbierto ? "hidden" : "auto";
        });

        // 3. Cerrar menú móvil automáticamente al hacer clic en un enlace
        const enlacesNav = menuNavegacion.querySelectorAll("a");
        enlacesNav.forEach(enlace => {
            enlace.addEventListener("click", () => {
                menuNavegacion.classList.remove("activo");
                botonMenu.classList.remove("abierto");
                document.body.style.overflow = "auto";
            });
        });
    }
});