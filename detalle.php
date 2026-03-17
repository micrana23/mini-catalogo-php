<?php
require_once("Producto.php");

/**
 *  Simulación de base de datos (igual que en index)
 */
$productos = [
    new Producto(1, "Pórtatil", 899, "imagenes/portatil.jpg", "Portátil potente ideal para trabajo y estudio."),
    new Producto(2, "Tablet", 499, "imagenes/tablet.jpg", "Tablet ligera perfecta para entretenimiento."),
    new Producto(3, "Smarphone", 699, "imagenes/movil.jpg", "Smarphone de última generación con gran rendimiento.")
];

/**
 * Validamos que el parámetro 'id' existe en la URL
 */
if(!isset($_GET['id'])){
    die("Error: producto no especificado");
}

$id = $_GET['id'];
$productoEncontrado = null;

/**
 *  Buscamos el producto por su ID
 */
foreach($productos as $producto){
    if($producto->getId() == $id){
        $productoEncontrado = $producto;
        break;
    }
}

/**
 * Si no se encuentra el producto, mostramos error
 */
if($productoEncontrado === null){
    die("Error: producto no encontrado");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del producto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="detalle">
        <!-- Imagen -->
         <img src="<?php echo $productoEncontrado->getImagen(); ?>" alt="Imagen producto">

        <!--Información -->
         <h1><?php echo $productoEncontrado->getNombre(); ?></h1>

         <p class="precio"><?php echo $productoEncontrado->getPrecio(); ?> €</p>

         <p class="descripcion">
            <?php echo $productoEncontrado->getDescripcion(); ?>
         </p>
        
        <!-- Volver -->
         <a href="index.php" class="btn"> Volver al catálogo</a>
    </div>
    
</body>
</html>
