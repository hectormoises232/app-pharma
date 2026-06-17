<?php include 'conexion.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario General</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <h1>Inventario General</h1>
        <section class="grid">
            <article class="card span-2"><p>STOCK TOTAL</p><div class="stat-number">12,482</div></article>
            <article class="card span-2"><p>VENCIMIENTOS</p><div class="stat-number" style="color:red;">142</div></article>
            <article class="card span-2"><p>NUEVOS INGRESOS</p><div class="stat-number">28</div></article>
            <article class="card span-2 blue-card"><p>ESTADO</p><div class="stat-number">Activo</div></article>

            <article class="card span-5">
                <div class="card-header">
                    <h3>Medicamentos</h3>
                    <div class="grupo-botones">
                        <button class="btn btn-add">➕</button>
                        <button class="btn btn-add">✏️</button>
                        <button class="btn btn-add">🗑️</button>
                    </div>
                </div>
                <table>
                    <thead><tr><th>Código</th><th>Nombre Comercial</th><th>Forma</th><th>Conc.</th><th>Receta</th></tr></thead>
                    <tbody>
                        <?php 
                        $medicamentos = $conexion->query("SELECT * FROM medicamentos");
                        while($med = $medicamentos->fetch_assoc()) { 
                        ?>
                        <tr class="fila-medicamento" data-id="<?php echo $med['id']; ?>" data-categoria="<?php echo $med['id_categoria']; ?>" onclick="filtrarLotes(<?php echo $med['id']; ?>)">
                            <td><?php echo $med['codigo']; ?></td>
                            <td><b><?php echo $med['nombre']; ?></b></td>
                            <td><?php echo $med['forma']; ?></td>
                            <td><?php echo $med['concentracion']; ?></td>
                            <td><span class="badge"><?php echo $med['receta']; ?></span></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </article>

            <article class="card span-3">
                <div class="card-header">
                    <h3>Categorías</h3>
                    <div class="grupo-botones">
                        <button class="btn btn-add" onclick="abrirModalCategoria('agregar')">➕</button>
                        <button class="btn btn-add" onclick="abrirModalCategoria('editar')">✏️</button>
                        <button class="btn btn-add" onclick="eliminarCategoria()">🗑️</button>
                    </div>
                </div>
                <table>
                    <thead><tr><th>Nombre</th><th>Items</th></tr></thead>
                    <tbody id="tabla-categorias">
                        <?php 
                        $categorias = $conexion->query("SELECT * FROM categorias");
                        while($cat = $categorias->fetch_assoc()) { 
                        ?>
                        <tr class="fila-categoria" onclick="seleccionarCategoria(this, <?php echo $cat['id']; ?>, '<?php echo $cat['nombre']; ?>', <?php echo $cat['items']; ?>)">
                            <td><?php echo $cat['nombre']; ?></td>
                            <td><span class="badge"><?php echo $cat['items']; ?> items</span></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </article>

            <article class="card span-full">
                <div class="card-header">
                    <h3>Trazabilidad de Lotes</h3>
                    <div class="grupo-botones">
                        <button class="btn btn-add">Agregar Lote</button>
                        <button class="btn btn-add">Editar</button>
                        <button class="btn btn-add">Eliminar</button>
                    </div>
                </div>
                <table>
                    <thead><tr><th>Nº Lote</th><th>Ingreso</th><th>Caducidad</th><th>Stock</th><th>Ubicación</th><th>P. Compra</th><th>P. Venta</th><th>Estado</th></tr></thead>
                    <tbody>
                        <?php 
                        $lotes = $conexion->query("SELECT * FROM lotes");
                        while($lote = $lotes->fetch_assoc()) { 
                        ?>
                        <tr class="fila-lote" data-medicamento="<?php echo $lote['id_medicamento']; ?>">
                            <td><?php echo $lote['numero_lote']; ?></td>
                            <td><?php echo $lote['ingreso']; ?></td>
                            <td><?php echo $lote['caducidad']; ?></td>
                            <td><b><?php echo $lote['stock']; ?></b></td>
                            <td><span class="badge"><?php echo $lote['ubicacion']; ?></span></td>
                            <td>$<?php echo $lote['precio_compra']; ?></td>
                            <td>$<?php echo $lote['precio_venta']; ?></td>
                            <td><?php echo $lote['estado']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </article>
        </section>
    </main>

    <div id="modalCategoria" class="modal">
        <div class="modal-content">
            <h3 id="tituloModal" style="margin-bottom: 15px;">Mantenimiento de Categoría</h3>
            
            <form method="POST" action="acciones.php">
                <input type="hidden" name="accion" id="accionFormulario" value="agregar_categoria">
                <input type="hidden" name="id" id="idCategoriaFormulario" value="">
                
                <div class="formulario-grupo">
                    <label>Nombre de la Categoría:</label>
                    <input type="text" name="nombre" id="nombreCategoria" required placeholder="Ej: Antibióticos">
                </div>
                
                <div class="formulario-grupo">
                    <label>Cantidad de Items:</label>
                    <input type="number" name="items" id="itemsCategoria" required placeholder="Ej: 24">
                </div>
                
                <div class="grupo-botones">
                    <button type="submit" class="btn btn-add" style="background-color: #2b6cb0; color: white;">Guardar</button>
                    <button type="button" class="btn btn-add" onclick="cerrarModal()">Cancelar</button>
                </div>
            </form>
            
        </div>
    </div>

   <script src="script.js"></script>

</body>
</html>