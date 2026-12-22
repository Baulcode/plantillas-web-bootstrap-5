// Cierra el menú móvil al pulsar un enlace de la misma página
document.querySelectorAll('#menu a[href*="#"]').forEach((enlace) => {
    enlace.addEventListener('click', () => {
        const menu = document.getElementById('menu');
        if (menu.classList.contains('show')) bootstrap.Collapse.getOrCreateInstance(menu).hide();
    });
});

// HTML estático: avisa de que el formulario aún no está conectado.
// Pon la URL de tu servicio en action="" y quita el atributo data-sin-conectar.
document.querySelectorAll('form[data-sin-conectar]').forEach((formulario) => {
    formulario.addEventListener('submit', (evento) => {
        evento.preventDefault();
        let aviso = formulario.querySelector('.alert');
        if (!aviso) {
            aviso = document.createElement('div');
            aviso.className = 'alert alert-warning mt-3';
            aviso.setAttribute('role', 'status');
            formulario.append(aviso);
        }
        aviso.textContent = 'Formulario de demostración: conéctalo a tu servidor para recibir mensajes.';
    });
});

// Botón de tema claro u oscuro (plantilla portafolio)
const botonTema = document.querySelector('[data-cambiar-tema]');
if (botonTema) {
    const raiz = document.documentElement;
    const aplicar = (tema) => {
        raiz.setAttribute('data-bs-theme', tema);
        botonTema.setAttribute('aria-pressed', String(tema === 'dark'));
    };
    let guardado = null;
    try { guardado = localStorage.getItem('tema'); } catch { /* almacenamiento bloqueado */ }
    aplicar(guardado ?? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
    botonTema.addEventListener('click', () => {
        const tema = raiz.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        aplicar(tema);
        try { localStorage.setItem('tema', tema); } catch { /* almacenamiento bloqueado */ }
    });
}
