<?php
    //es una estructura de control de bucle
    //esta tiene un inicio un fin y un incremento 
    for ($i=1; $i < 10 ; $i++) {
        echo $i; 
        echo "<br>";
        
    }

    //Tablas de multiplicar 
    $numero = 100;
    for ($i=1; $i <= 10 ; $i++) { 
        $tabla  = $numero . "x" .$i."=" . ($numero* $i);
        echo "$tabla"."<br>";
    }

?>