<?php

    $numero = 5; //Entero
    $decimal = 5.5; //float
    $decimalLargo = 5.5555555; //double
    $valor = true; //boolean
    $cadena = 'esto es un texto simple';
    $cadena2 = "Este texto soporta variables: $numero";
    $valores = [
        'nombre' => 'Paulina',
        'edad'   => 25,
        'correo' => 'correo@correo.com',
        'descripcion' => 'Esta es una descripción'
    ];
    
    echo ($valores['correo']).'<br>';
    

    //Variables GET y POST
    echo $_GET['nombre'];
    echo $_GET['edad'];

?>