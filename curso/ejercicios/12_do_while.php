<?php
    //si necesitas una iteracion segura
    //y desoues una evaluacion usa do while

    //validacion simple
    do {
        $respuesta = "no";
        echo "¿Continuar?(si/no):$respuesta";
    } while ($respuesta === "si");

    //iteracion garantizada
    $contador = 1;
    do{
        echo"Ejecucion # $contador";
        $contador + $contador + 1;
    }while($contador <= 3);
?>