<?php

    //ARREGLOS ASOCIATIVOS 

    //Utilizan claves como (keys)estas son personalizadas en lugar de usar indices 


    //declaracion
    $persona = array(
        "nombre" => "Fatima",
        "edad" => "21",
        "ciudad" => "CDMX"
    );


    $producto =[ 
        "nombre" => "Laptop",
        "precio" => 100000,
        "marca" => "lenovo"
    ];

    //acceso
    echo $persona["nombre"];

    //agregar elementos 
    $persona["profesion"] = "Ing";
    echo "<pre>";
    var_dump($persona);
    echo "<pre>";









?>