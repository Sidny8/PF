var subMenu = document.querySelector('.submenu');
var openSubMenu = document.querySelector('.open_submenu');

openSubMenu.addEventListener('click', function() {
    subMenu.classList.toggle('show');
})

document.addEventListener('click', function(e) {
    if (subMenu.classList.contains('show')
        && !subMenu.contains(e.target)
        && !openSubMenu.contains(e.target)) {

        subMenu.classList.remove('show');
    }
});
window.addEventListener("DOMContentLoaded", function() {
    var mensaje = document.getElementById("mensaje-error");
    
    if (mensaje) {
        setTimeout(function() {
            mensaje.style.display = "none";
        }, 1000); // 3000 = 3 segundos
    }
});