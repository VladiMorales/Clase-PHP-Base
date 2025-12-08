<?php
    $productos = [
        ['nombre' => 'Teclado', 'precio' => 200, 'stock' => 10],
        ['nombre' => 'Mouse', 'precio' => 50, 'stock' => 0],
        ['nombre' => 'Monitor', 'precio' => 1500, 'stock' => 5],
    ];

    echo "<h1>Lista de Inventario</h1>";
    echo "<ul>";

    foreach ($productos as $item) {
        echo "<li>" . $item['nombre'] . ": ";
        
        if ($item['stock'] > 0) {
            echo "Disponible ($" . $item['precio'] . ")";
        } else {
            echo "<strong>AGOTADO</strong>";
        }
        
        echo "</li>";
    }

    echo "</ul>";
?>