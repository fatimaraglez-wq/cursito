<?php
    /* var_dump($_POST);
    $materia  = $_POST['materia'];

    if ($materia =='web') {
        echo "Felicidades por estudiar!!";
    } */

        if($_SERVER["REQUEST_METHOD"]== "POST"){
            echo "Procesado con eexito";

        }else{
            echo "El formulario no se proceso";
        }