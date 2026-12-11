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
const fila = cell.closest("tr");
const valor = String(cell.textContent).trim();

fila.classList.remove("active-cell", "notactive-cell");

if (valor === "1") {
  fila.classList.add("active-cell");
  
} else if (valor === "0") {
  fila.classList.add("notactive-cell");
}

const img = document.querySelector("#fadingImage .imagen3");

let visible = true;

setInterval(() => {
  visible = !visible;
  img.style.opacity = visible ? "1" : "0";
}, 2000);