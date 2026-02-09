<?php

    $coches  = ["deporticvo", "sedan", "camioneta"];
    for ($i=0; $i < count($coches) ; $i++) { 
        echo "el indice $i esta". $coches[$i];
        echo"<br>";
    }
    echo "<hr>";

    //Recorrer indexados con foreach
    $numeros = [1,4,7,8,9,6,3];
    foreach ($numeros as $numeros) {
        echo $numeros;
        echo("<br>");
    }
    echo "<hr>";

    foreach ($numeros as $indice => $valor) {
        echo "El indice es $indice y el valor es $valor";
        echo("<br>");
    }

?>