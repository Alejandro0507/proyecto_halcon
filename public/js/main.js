/**
 * JavaScript Principal - Alerta Halcón
 * Autor: Jair Alejandro Saldaña Zepeda
 */

document.addEventListener('DOMContentLoaded', function() {
    // Auto-ocultar alertas después de 5 segundos
    const alertas = document.querySelectorAll('.alerta');
    alertas.forEach(function(alerta) {
        setTimeout(function() {
            alerta.style.opacity = '0';
            alerta.style.transition = 'opacity 0.3s ease';
            setTimeout(function() {
                alerta.remove();
            }, 300);
        }, 5000);
    });

    // Confirmación antes de eliminar
    const botonesEliminar = document.querySelectorAll('[data-confirmar]');
    botonesEliminar.forEach(function(boton) {
        boton.addEventListener('click', function(e) {
            const mensaje = this.getAttribute('data-confirmar') || '¿Estás seguro de realizar esta acción?';
            if (!confirm(mensaje)) {
                e.preventDefault();
            }
        });
    });

    // Validación de formularios
    const formularios = document.querySelectorAll('form[data-validar]');
    formularios.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const campos = form.querySelectorAll('[required]');
            let valido = true;

            campos.forEach(function(campo) {
                if (!campo.value.trim()) {
                    valido = false;
                    campo.classList.add('campo-error');
                } else {
                    campo.classList.remove('campo-error');
                }
            });

            if (!valido) {
                e.preventDefault();
                alert('Por favor, completa todos los campos obligatorios.');
            }
        });
    });

    // Previsualización de archivos
    const inputsArchivo = document.querySelectorAll('input[type="file"]');
    inputsArchivo.forEach(function(input) {
        input.addEventListener('change', function() {
            const preview = document.getElementById(this.id + '-preview');
            if (preview && this.files.length > 0) {
                preview.innerHTML = '';
                Array.from(this.files).forEach(function(file) {
                    const item = document.createElement('div');
                    item.className = 'archivo-item';
                    item.textContent = file.name + ' (' + formatearTamanio(file.size) + ')';
                    preview.appendChild(item);
                });
            }
        });
    });
});

/**
 * Formatear tamaño de archivo
 */
function formatearTamanio(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}
