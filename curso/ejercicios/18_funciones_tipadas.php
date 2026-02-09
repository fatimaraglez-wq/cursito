<?php

    //FUNCIONES CON TIPADO DE DAROS 
    declare(strict_types =0);
    function dividir(float $valor1, float $valor2) : float {
        return $valor1 / $valor2;
    }

    echo dividir (10,2);

?>