<?php
    //CONEXION CON MYSQLI
    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "cursoo";
    $conexion = mysqli_connect($servidor, $usuario, $password, $bd);

    $nombres = "Fatima";
    $email = "fatima.ram@gmail.com";

    $sql = "INSERT INTO  t_usuarios (Nombre, Email)
    VALUES ('$nombres','$email')";

    if(mysqli_query($conexion, $sql)){
        echo "Usuario agregado con exito";
    }else{
       echo "Usuario no se agregado ".mysqli_error($conexion) ; 
    }
    mysqli_close($conexion);
?>