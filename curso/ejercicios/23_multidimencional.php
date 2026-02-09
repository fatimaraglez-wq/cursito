<?php

    //ARREGLO MULTIDIMENCIONAL
    //Es un arreglo que contiene otros arreglos como elementos 

    #ARREGLO BIDIMENCIONAL

    $estudiantes =[
        ["Fatima",20,"ing"],
        ["Andrea",21,"ing"]
    ];

    echo $estudiantes[0][0];//fatima
    echo "<br>";
    echo $estudiantes[1][2];//profecion


    #ARREGLO MULTIDIMENCIONAL ASOCIATIVO  
    $productos =[
        "laptop" => [
            "marca" => "hp",
            "precio" => 8000,
            "stock" => 5
        ],
        "mouse" => [
            "marca" => "logitech",
            "precio" => 500,
            "stock" => 20
        ]
    ];
    echo "<br>";
      //adquirir el precio de la laptop
      echo $productos["laptop"]["precio"];


?>