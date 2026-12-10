const fila = cell.closest("tr");
const valor = String(cell.textContent).trim();

fila.classList.remove("active-cell", "notactive-cell");

if (valor === "1") {
  fila.classList.add("active-cell");
  
} else if (valor === "0") {
  fila.classList.add("notactive-cell");
}
