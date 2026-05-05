document.addEventListener('DOMContentLoaded', () => {

    // -- Mostrar / ocultar contraseña --
    const eyeBtn  = document.getElementById('eyeBtn');
    const passInp = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    eyeBtn.addEventListener('click', () => {
        const visible  = passInp.type === 'text';
        passInp.type   = visible ? 'password' : 'text';
        eyeIcon.className = visible ? 'bi bi-eye' : 'bi bi-eye-slash';
    });

    // -- Autocompletar credenciales de prueba --
    document.querySelectorAll('[data-fill]').forEach(el => {
        el.addEventListener('click', () => {
            const input = document.getElementById(el.dataset.fill);
            if (!input) return;
            input.value = el.dataset.val;
            input.focus();
        });
    });

});