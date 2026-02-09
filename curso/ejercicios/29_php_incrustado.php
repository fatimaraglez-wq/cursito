<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INCRUSTADO</title>
</head>
<body>
    <h1>Bienvenidos</h1>
    <?php
        $nombre = "juan";
        echo "<p>Hola $nombre<p>";
    ?>

    <p>Este es un bucle de controles div </p>
    <ul>
    <?php 
       
        $usuario = "usuario1";
        $edad = 35;
        for ($i=0; $i <= 4 ; $i++) :
            echo "<li>$i</li>";
        endfor;
    ?>
    </ul>
    <h2>Usuario: <?=  $nombre ?></h2>
    <p>Edad: <?=  $edad ?></p>

    
    
</body>
</html>