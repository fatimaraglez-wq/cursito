<?php

    //Los arreglos mixtos basicamente tienen indices y llaves 
    $arregloMixto =[
        "curso" => "php 8",
        0 => "Facultad Autodidacta",
        "tipo" => "backend",
        1 => "progra web"
    ];
    echo $arregloMixto["curso"];
    echo ("<br>");
    echo $arregloMixto[1];

?>