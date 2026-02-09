<?php
    //ARREGLO--> es una estructura de datos que permiten almacener multiples valores

    //ARREGLOS INDEXADOS
    //deeclaracion con array
    $frutas = array ("manzana", "pera", "uva");
    echo $frutas [1];
    

    echo "<pre>";
    var_dump($frutas);


    //Sintaxis corta con array 
    $colores=["rojo","rosa","morado"];
    echo "<pre>";
    var_dump($colores);


    //Agregar un elemento al final del arreglo
    $colores[]= "gris"; 
    $colores[1]= "Azul";
    var_dump($colores);



//Va a estar asociado a un indice por eso se le llama indexado es como un indice en un libro

?>