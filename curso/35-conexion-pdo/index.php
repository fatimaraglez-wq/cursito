<?php
try {
    $servidor = "localhost";
    $usuario = "root";
    $password = "";
    $bd = "cursoo";

    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$bd",
        $usuario,
        $password
    );

    $nombres = "linus";
    $email = "linux.123@gmail.com";

    $sql = "INSERT INTO t_usuarios (Nombre, Email)
            VALUES (:nombres, :email)";

    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':nombres', $nombres);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    echo "Usuario agregado con éxito";
} catch (PDOException $th) {
    echo "Error: " . $th->getMessage();
}
