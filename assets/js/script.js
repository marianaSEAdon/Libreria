function updateFooterYear(){
    const yearSpan = document.getElementById('current-year')
    if(yearSpan) {
        yearSpan.textContent = new Date().getFullYear();
    }
}

document.addEventListener('DOMContentLoaded', function (){
    updateFooterYear();
});

function eliminar() {
    var respuesta = confirm("¿Estás seguro que quieres eliminar?");
    return respuesta;
}
