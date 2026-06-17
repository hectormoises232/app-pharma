
let catSeleccionada_ID = null;
let catSeleccionada_Nombre = "";
let catSeleccionada_Items = "";


function seleccionarCategoria(filaHTML, id, nombre, items) {
    catSeleccionada_ID = id;
    catSeleccionada_Nombre = nombre;
    catSeleccionada_Items = items;

   
    let todasLasFilas = document.querySelectorAll('.fila-categoria');
    todasLasFilas.forEach(function(f) {
        f.classList.remove('fila-seleccionada');
    });

  
    filaHTML.classList.add('fila-seleccionada');
    
  
    filtrarMedicamentos(id);
}


function abrirModalCategoria(modo) {
    let modal = document.getElementById("modalCategoria");
    let titulo = document.getElementById("tituloModal");
    let inputAccion = document.getElementById("accionFormulario");
    let inputNombre = document.getElementById("nombreCategoria");
    let inputItems = document.getElementById("itemsCategoria");
    let inputId = document.getElementById("idCategoriaFormulario");

    if (modo === 'agregar') {
        titulo.innerText = "Agregar Nueva Categoría";
        inputAccion.value = "agregar_categoria";
        inputNombre.value = "";
        inputItems.value = "";
        inputId.value = "";
        modal.style.display = "flex";
    } 
    else if (modo === 'editar') {
        if (catSeleccionada_ID === null) {
            alert("Por favor, haz clic en una categoría de la tabla primero para seleccionarla.");
            return;
        }
        titulo.innerText = "Editar Categoría";
        inputAccion.value = "editar_categoria";
        inputNombre.value = catSeleccionada_Nombre;
        inputItems.value = catSeleccionada_Items;
        inputId.value = catSeleccionada_ID;
        modal.style.display = "flex";
    }
}


function eliminarCategoria() {
    if (catSeleccionada_ID === null) {
        alert("Por favor, selecciona una categoría haciendo clic en la tabla antes de eliminar.");
        return;
    }
    
    let confirmar = confirm("¿Estás seguro de que deseas eliminar la categoría: " + catSeleccionada_Nombre + "?");
    if (confirmar) {
        
        window.location.href = "acciones.php?eliminar_categoria=" + catSeleccionada_ID;
    }
}


function cerrarModal() {
    document.getElementById("modalCategoria").style.display = "none";
}


function filtrarMedicamentos(idCategoria) {
    let medicamentos = document.querySelectorAll(".fila-medicamento");
    let primerVisible = null;
    
    medicamentos.forEach(function(row) {
        if(row.getAttribute("data-categoria") == idCategoria) {
            row.style.display = "table-row";
            if(!primerVisible) primerVisible = row;
        } else {
            row.style.display = "none";
        }
    });

    if (primerVisible) {
        filtrarLotes(primerVisible.getAttribute("data-id"));
    } else {
        filtrarLotes(0);
    }
}


function filtrarLotes(idMedicamento) {
    let lotes = document.querySelectorAll(".fila-lote");
    lotes.forEach(function(row) {
        if(row.getAttribute("data-medicamento") == idMedicamento) {
            row.style.display = "table-row";
        } else {
            row.style.display = "none";
        }
    });
}