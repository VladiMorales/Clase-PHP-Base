<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Variables POST y GET</title>
</head>
<body>
    
    <form action="form.php" method="POST">
        <h3>Formulario Prueba</h3>

        <p>
            <input type="text" placeholder="Introduce un nombre" name="nombre">
        </p>
        <p>
            <input type="number" placeholder="Introduce tu edad" name="edad">
        </p>
        
        <input type="submit" value="Enviar">
    </form>

    <div>
        <?php
            echo "<p>Datos en GET</p>";
            echo $_POST['nombre'].'<br>';
            echo $_POST['edad'];
        ?>
    </div>

</body>
</html>
