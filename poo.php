<?php

class Producto {
    // 1. Atributos
    private string $nombre;
    private float $precio;
    
    // Propiedad estática
    public static int $totalProductos = 0;

    // 2. Constructor
    public function __construct(string $nombre, float $precio) {
        $this->nombre = $nombre;
        $this->setPrecio($precio); 
            
        self::$totalProductos++; 
    }

    // 3. Getters
    public function getNombre(): string {
        return strtoupper($this->nombre); //devolver siempre en mayúsculas
    }

    public function getPrecio(): float {
        return $this->precio;
    }

    // 4. Setters (Escritura con validación)
    public function setPrecio(float $nuevoPrecio): void {
        if ($nuevoPrecio < 0) {
            echo "Error: El precio no puede ser negativo.<br>";
        } else {
            $this->precio = $nuevoPrecio;
        }
    }

    // 5. Método Estático
    public static function obtenerResumen(): string {
        return "Actualmente hay " . self::$totalProductos . " productos creados.";
    }
}

// Creación de las instancias

// Uso de estático antes de crear nada
echo Producto::obtenerResumen() . "<br>"; // 0 productos

// Creando objetos
$prod1 = new Producto("Laptop", 1500);
$prod2 = new Producto("Mouse", 20);

// encapsulamiento
// echo $prod1->precio; // ERROR FATAL (es privado)
echo "Producto: " . $prod1->getNombre() . " - Precio: $" . $prod1->getPrecio() . "<br>";

// Setter
$prod2->setPrecio(-50); // Muestra error
echo "Precio actual Mouse: $" . $prod2->getPrecio() . "<br>";

// Verificando estático actualizado
echo Producto::obtenerResumen(); // 2 productos
?>