document.addEventListener("DOMContentLoaded", () => {
    // Configuración del observador para animar elementos al hacer scroll
    const observador = new IntersectionObserver((entradas) => {
        entradas.forEach(entrada => {
            if (entrada.isIntersecting) {
                entrada.target.classList.add('visible');
                observador.unobserve(entrada.target); 
            }
        });
    }, {
        threshold: 0.1
    });

    // Selecciona todos los elementos con la clase de animación
    const elementosAnimables = document.querySelectorAll('.animar-fade-up');
    
    // Aplica el retraso escalonado a cada elemento y activa la observación
    elementosAnimables.forEach((el, index) => {
        el.style.transitionDelay = `${index * 0.1}s`;
        observador.observe(el);
    });
});