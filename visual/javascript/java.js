//lo que hace estas funciones es coger la id del las distintos div los cuales hace la funcion de gauradrlos como variables en una constante tomandolos como un getElementBYid
const menu = document.getElementById('menu');
const sidebar = document.getElementById('sidebar');
const main = document.getElementById('main');


//esto lo que hacees llamar ala variable menu con un event que le envento es al momento del click que cree la clase menu toggle al momento del click en la clase ya existen en el div con el css presestablecido
menu.addEventListener('click', () => {
    sidebar.classList.toggle('menu-toggle');
    menu.classList.toggle('menu-toggle');
    main.classList.toggle('menu-toggle');
});

document.addEventListener("DOMContentLoaded", function () {
    const carrusel = document.querySelector('.staff-container');
    carrusel.scrollLeft = -150;
    let isPaused = false;
    const tiempoEspera = 2500;

    carrusel.addEventListener('mouseenter', () => isPaused = true);
    carrusel.addEventListener('mouseleave', () => isPaused = false);

    setInterval(() => {
        if (!isPaused) {
            const tarjeta = document.querySelector('.staff-card');
            const distanciaMovimiento = tarjeta.offsetWidth + 30;

            if (carrusel.scrollLeft + carrusel.clientWidth >= carrusel.scrollWidth - 10) {
                carrusel.scrollTo({ left: 0, behavior: 'smooth' });
            } else {
                carrusel.scrollBy({ left: distanciaMovimiento, behavior: 'smooth' });
            }
        }
    }, tiempoEspera);
});

; 