<?php
require_once("Producto.php");

/**
 * Array de productos (simulación de base de datos)
 * En un proyecto real esto vendría de una BD
 */
$productos = [
    new Producto(1, "Portátil", 899, "imagenes/portatil.jpg", "Portátil potente ideal para trabajo y estudio."),
    new Producto(2, "Tablet", 499, "imagenes/tablet.jpg", "Tablet ligera perfecta para entretenimiento."),
    new Producto(3, "Smarphone", 699, "imagenes/movil.jpg", "Smarphone de última generación con gran rendimiento.")
];

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Catálogo PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Mi Catálogo de Productos</h1>

    <div class="contenedor">
        <?php
        //Recorremos el array de productos y mostramos cada uno en formato tarjeta
        foreach($productos as $producto){
        ?>
            <div class="card">
                <!-- Imagen del producto -->
                 <img src="<?php echo $producto->getImagen(); ?>" alt="Imagen producto">

                <!-- Nombre -->
                 <h2><?php echo $producto->getNombre(); ?></h2>
                
                <!-- Precio --> 
                 <p class="precio"><?php echo $producto->getPrecio(); ?> €</p>
                
                <!-- Enlace a detatlle pasando el ID por GET -->
                 <a href="detalle.php?id=<?php echo $producto->getId(); ?>" class="btn">
                    Ver detalle
                 </a>
            </div>
        <?php } ?>
    </div>

        
</body>
</html>