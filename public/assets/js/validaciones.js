/**
 * Nexus Gaming - Validaciones de Formularios del Lado del Cliente
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // ==========================================
    // 1. VALIDACIÓN FORMULARIO INICIO SESIÓN
    // ==========================================
    const loginForm = document.getElementById('login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            let esValido = true;
            
            const correo = document.getElementById('correo');
            const password = document.getElementById('password');
            
            // Limpiar errores anteriores
            limpiarErrores();

            // Validar Correo
            if (!correo.value.trim()) {
                mostrarError('correo', 'El correo electrónico es obligatorio.');
                esValido = false;
            } else if (!validarFormatoCorreo(correo.value.trim())) {
                mostrarError('correo', 'El formato del correo electrónico no es válido.');
                esValido = false;
            }

            // Validar Contraseña
            if (!password.value) {
                mostrarError('password', 'La contraseña es obligatoria.');
                esValido = false;
            }

            if (!esValido) {
                e.preventDefault();
            }
        });
    }

    // ==========================================
    // 2. VALIDACIÓN FORMULARIO DE REGISTRO
    // ==========================================
    const registroForm = document.getElementById('registro-form');
    if (registroForm) {
        // Restringir que el campo de teléfono solo acepte números en tiempo real
        const telefonoInput = document.getElementById('telefono');
        if (telefonoInput) {
            telefonoInput.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
            });
        }

        registroForm.addEventListener('submit', (e) => {
            let esValido = true;
            
            const nombre = document.getElementById('nombre');
            const apellido = document.getElementById('apellido');
            const correo = document.getElementById('correo');
            const telefono = document.getElementById('telefono');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            limpiarErrores();

            // Validar Nombre
            if (!nombre.value.trim()) {
                mostrarError('nombre', 'El nombre es obligatorio.');
                esValido = false;
            }

            // Validar Apellido
            if (!apellido.value.trim()) {
                mostrarError('apellido', 'El apellido es obligatorio.');
                esValido = false;
            }

            // Validar Correo
            if (!correo.value.trim()) {
                mostrarError('correo', 'El correo electrónico es obligatorio.');
                esValido = false;
            } else if (!validarFormatoCorreo(correo.value.trim())) {
                mostrarError('correo', 'El formato del correo electrónico no es válido.');
                esValido = false;
            }

            // Validar Teléfono (opcional, pero si se escribe debe ser numérico)
            if (telefono && telefono.value.trim() && !/^[0-9]{10,15}$/.test(telefono.value.trim())) {
                mostrarError('telefono', 'El teléfono debe contener entre 10 y 15 dígitos numéricos.');
                esValido = false;
            }

            // Validar Contraseña
            if (!password.value) {
                mostrarError('password', 'La contraseña es obligatoria.');
                esValido = false;
            } else {
                const val = password.value;
                let erroresPass = [];
                if (val.length < 8) {
                    erroresPass.push('mínimo 8 caracteres');
                }
                if (!/[A-Z]/.test(val)) {
                    erroresPass.push('una mayúscula');
                }
                if (!/[a-z]/.test(val)) {
                    erroresPass.push('una minúscula');
                }
                if (!/\d/.test(val)) {
                    erroresPass.push('un número');
                }
                if (!/[@$!%*?&#.\-_]/.test(val)) {
                    erroresPass.push('un carácter especial (@$!%*?&#.-_)');
                }
                
                if (erroresPass.length > 0) {
                    mostrarError('password', 'Requisitos faltantes: ' + erroresPass.join(', ') + '.');
                    esValido = false;
                }
            }

            // Validar Confirmación
            if (!confirmPassword.value) {
                mostrarError('confirm-password', 'Por favor, confirme su contraseña.');
                esValido = false;
            } else if (password.value !== confirmPassword.value) {
                mostrarError('confirm-password', 'Las contraseñas no coinciden.');
                esValido = false;
            }

            if (!esValido) {
                e.preventDefault();
            }
        });
    }

    // ==========================================
    // 3. VALIDACIÓN FORMULARIO DE PRODUCTO (ADMIN)
    // ==========================================
    const productoForm = document.getElementById('producto-form');
    if (productoForm) {
        productoForm.addEventListener('submit', (e) => {
            let esValido = true;
            
            const nombre = document.getElementById('nombre_prod');
            const descripcion = document.getElementById('desc_prod');
            const precio = document.getElementById('precio_prod_dummy');
            const stock = document.getElementById('stock_prod');
            const categoria = document.getElementById('cat_prod');
            const plataforma = document.getElementById('plat_prod');
            
            limpiarErrores();

            // Validar Nombre
            if (!nombre.value.trim()) {
                mostrarError('nombre', 'El nombre del producto es obligatorio.');
                esValido = false;
            }

            // Validar Descripción
            if (!descripcion.value.trim()) {
                mostrarError('descripcion', 'La descripción es obligatoria.');
                esValido = false;
            }

            // Validar Precio
            const precioVal = parseFloat(precio.value);
            if (isNaN(precioVal) || precioVal <= 0) {
                mostrarError('precio', 'El precio debe ser un número superior a $0.00.');
                esValido = false;
            }

            // Validar Stock
            const stockVal = parseInt(stock.value);
            if (isNaN(stockVal) || stockVal < 0) {
                mostrarError('stock', 'El stock debe ser un número mayor o igual a 0.');
                esValido = false;
            }

            // Validar Categoría
            if (!categoria.value) {
                mostrarError('categoria', 'Debe seleccionar una categoría.');
                esValido = false;
            }

            // Validar Plataforma
            if (!plataforma.value) {
                mostrarError('plataforma', 'Debe seleccionar una plataforma.');
                esValido = false;
            }

            // Validar Imagen (URL)
            const imagen = document.getElementById('imagen');
            if (imagen) {
                if (!imagen.value.trim()) {
                    mostrarError('imagen', 'La URL de la imagen principal es obligatoria.');
                    esValido = false;
                } else if (!/^(https?:\/\/)/i.test(imagen.value.trim())) {
                    mostrarError('imagen', 'La URL debe comenzar con http:// o https://.');
                    esValido = false;
                }
            }

            if (!esValido) {
                e.preventDefault();
            }
        });
    }

    // ==========================================
    // 4. VALIDACIÓN FORMULARIO DE EDICIÓN DE PERFIL
    // ==========================================
    const perfilForm = document.getElementById('perfil-form');
    if (perfilForm) {
        // Restringir que el campo de teléfono solo acepte números en tiempo real
        const telefonoInput = document.getElementById('telefono');
        if (telefonoInput) {
            telefonoInput.addEventListener('input', (e) => {
                e.target.value = e.target.value.replace(/[^0-9]/g, '');
            });
        }

        perfilForm.addEventListener('submit', (e) => {
            let esValido = true;
            
            const nombre = document.getElementById('nombre');
            const apellido = document.getElementById('apellido');
            const telefono = document.getElementById('telefono');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');
            
            limpiarErrores();

            // Validar Nombre
            if (!nombre.value.trim()) {
                mostrarError('nombre', 'El nombre es obligatorio.');
                esValido = false;
            } else if (nombre.value.trim().length > 20) {
                mostrarError('nombre', 'El nombre no puede exceder los 20 caracteres.');
                esValido = false;
            }

            // Validar Apellido
            if (!apellido.value.trim()) {
                mostrarError('apellido', 'El apellido es obligatorio.');
                esValido = false;
            } else if (apellido.value.trim().length > 20) {
                mostrarError('apellido', 'El apellido no puede exceder los 20 caracteres.');
                esValido = false;
            }

            // Validar Teléfono (opcional, pero si se escribe debe ser numérico)
            if (telefono && telefono.value.trim()) {
                if (!/^[0-9]+$/.test(telefono.value.trim())) {
                    mostrarError('telefono', 'El teléfono debe contener únicamente números.');
                    esValido = false;
                } else if (telefono.value.trim().length > 20) {
                    mostrarError('telefono', 'El teléfono no puede exceder los 20 caracteres.');
                    esValido = false;
                }
            }

            // Validar Contraseña (opcional, solo si no está vacía)
            if (password && password.value) {
                const val = password.value;
                let erroresPass = [];
                if (val.length < 8) {
                    erroresPass.push('mínimo 8 caracteres');
                }
                if (val.length > 50) {
                    erroresPass.push('máximo 50 caracteres');
                }
                if (!/[A-Z]/.test(val)) {
                    erroresPass.push('una mayúscula');
                }
                if (!/[a-z]/.test(val)) {
                    erroresPass.push('una minúscula');
                }
                if (!/\d/.test(val)) {
                    erroresPass.push('un número');
                }
                if (!/[@$!%*?&#.\-_]/.test(val)) {
                    erroresPass.push('un carácter especial (@$!%*?&#.-_)');
                }
                
                if (erroresPass.length > 0) {
                    mostrarError('password', 'Requisitos faltantes: ' + erroresPass.join(', ') + '.');
                    esValido = false;
                }

                // Validar Confirmación
                if (!confirmPassword.value) {
                    mostrarError('confirm-password', 'Por favor, confirme su contraseña.');
                    esValido = false;
                } else if (password.value !== confirmPassword.value) {
                    mostrarError('confirm-password', 'Las contraseñas no coinciden.');
                    esValido = false;
                }
            }

            if (!esValido) {
                e.preventDefault();
            }
        });
    }
});

// ==========================================
// HELPERS DE VALIDACIÓN Y MANIPULACIÓN DOM
// ==========================================

function validarFormatoCorreo(email) {
    const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    return re.test(email);
}

function mostrarError(campoId, mensaje) {
    const errorSpan = document.getElementById(`error-${campoId}`);
    if (errorSpan) {
        errorSpan.textContent = mensaje;
        
        // Agregar borde rojo al input correspondiente
        let inputField = document.getElementById(campoId) || document.getElementById(`${campoId}_prod`);
        if (!inputField && campoId.includes('-')) {
            inputField = document.getElementById(campoId.replace(/-/g, '_'));
        }
        if (inputField) {
            inputField.style.borderColor = 'var(--danger-color)';
        }
    }
}

function limpiarErrores() {
    // Limpiar textos de error
    document.querySelectorAll('.error-msg').forEach(span => {
        span.textContent = '';
    });
    
    // Limpiar bordes rojos de los inputs
    document.querySelectorAll('.input-gamer, .textarea-gamer, .select-gamer, input[type="email"], input[type="password"], input[type="text"]').forEach(input => {
        input.style.borderColor = '';
    });
}
