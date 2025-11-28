// Navegación móvil
document.addEventListener('DOMContentLoaded', function() {
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }

    // Auto-ocultar alerts después de 5 segundos
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.display = 'none';
        }, 5000);
    });
});


// Filtros del catálogo
document.addEventListener('DOMContentLoaded', function() {
    const filtroBtns = document.querySelectorAll('.filtro-btn');
    const hamburguesaCards = document.querySelectorAll('.hamburguesa-card');
    
    if (filtroBtns.length > 0) {
        filtroBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Remover active de todos los botones
                filtroBtns.forEach(b => b.classList.remove('active'));
                // Agregar active al botón clickeado
                this.classList.add('active');
                
                const filtro = this.getAttribute('data-filtro');
                
                // Filtrar hamburguesas
                hamburguesaCards.forEach(card => {
                    if (filtro === 'todas') {
                        card.style.display = 'block';
                    } else if (filtro === 'destacadas') {
                        if (card.getAttribute('data-categoria').includes('destacadas')) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    } else if (filtro === 'economicas') {
                        if (card.getAttribute('data-categoria').includes('economicas')) {
                            card.style.display = 'block';
                        } else {
                            card.style.display = 'none';
                        }
                    }
                });
            });
        });
    }
    
    // Botones de pedido
    const pedidoBtns = document.querySelectorAll('.btn-pedido');
    pedidoBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const hamburguesa = this.getAttribute('data-hamburguesa');
            alert(`¡Excelente elección! Has seleccionado: ${hamburguesa}\n\nSerás redirigido al formulario de pedido.`);
            // Aquí podrías redirigir al formulario de contacto
            // window.location.href = '/contact';
        });
    });
});