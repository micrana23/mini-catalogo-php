<?php

/**
 * Clase producto
 * 
 * Representa un producto dentro de un catálogo.
 * Se encarga de almacenar la información básica de cada producto
 * y proporcionar acceso a sus propiedades mediante getters.
 */

class Producto {
    // Propiedades privadas (encapsulación)
    private $id;
    private $nombre;
    private $precio; 
    private $imagen;
    private $descripcion;

    // Constructor de la clase Producto
    public function __construct($id, $nombre, $precio, $imagen, $descripcion){
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->imagen = $imagen;
        $this->descripcion = $descripcion;

    }
    // Devuelve el id del producto
    public function getId(){
        return $this->id;
    }
    // Devuelve el nombre del producto
    public function getNombre(){
        return $this->nombre;
    }
    // Devuelve el precio del producto
     public function getPrecio(){
        return $this->precio;
    }
    // Devuelve la imagen del producto
     public function getImagen(){
        return $this->imagen;
    }
    // Devuelve la descripción del producto
     public function getDescripcion(){
        return $this->descripcion;
    }

    
}
?>