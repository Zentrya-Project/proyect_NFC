document.addEventListener("DOMContentLoaded", () => {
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

    const elementosAnimables = document.querySelectorAll('.animar-fade-up');
    
    elementosAnimables.forEach((el, index) => {
        el.style.transitionDelay = `${index * 0.1}s`;
        observador.observe(el);
    });
});