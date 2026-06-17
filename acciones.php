<?php
include 'conexion.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
  
    if ($_POST['accion'] == 'agregar_categoria') {
        $nombre = $_POST['nombre'];
        $items = $_POST['items'];
        $sql = "INSERT INTO categorias (nombre, items) VALUES ('$nombre', $items)";
        $conexion->query($sql);
    }
    
   
    if ($_POST['accion'] == 'editar_categoria') {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $items = $_POST['items'];
        $sql = "UPDATE categorias SET nombre='$nombre', items=$items WHERE id=$id";
        $conexion->query($sql);
    }
}


if (isset($_GET['eliminar_categoria'])) {
    $id = $_GET['eliminar_categoria'];
    $sql = "DELETE FROM categorias WHERE id=$id";
    $conexion->query($sql);
}


header("Location: index.php");
exit();
?>