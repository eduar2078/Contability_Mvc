/* ============================================================
   SILENCIADOR DE CONSOLA (Modo Producción)
   ============================================================ */
if (typeof APP_DEBUG !== 'undefined' && APP_DEBUG === false) {
    console.log = function() {};
    console.warn = function() {};
    console.info = function() {};
    // console.error = function() {}; // Descomenta esta línea si también quieres ocultar los errores rojos
}

/* ============================================================
   FUNCIONES GENERALES DE LA APP
   ============================================================ */
function validEmptyFields(idForm){
    // Obtener el formulario por su ID
    var form = $("#" + idForm);
    // Bandera para indicar si todos los campos son válidos
    var fieldsValid = true;
    // Recorrer todos los campos con la clase 'fieldResponse' dentro del formulario
    form.find('.fieldResponse').each(function(index, element) {
        // Verificar si el valor del campo está vacío
        if ($(element).val() === '' && $(element).prop('required')) {
            // Si el campo está vacío, marcarlo como inválido y mostrar un mensaje de error
            $(element).addClass('is-invalid');
            // Cambiar la variable que controla si los campos estan vacíos
            fieldsValid = false;
        } else {
            // Si el campo no está vacío, quitar cualquier clase de error que tenga
            $(element).removeClass('is-invalid');
            // Y agregar una clase de validado
            $(element).addClass('is-valid');
        }
    });

    // Retornar el estado de validación de los campos
    return fieldsValid;
}