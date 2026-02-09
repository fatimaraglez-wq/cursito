<?php
//OPERADOR LOGICO AND
    print(true && true);//true
    echo "<hr>";
    var_dump(true && false);//false
    echo "<hr>";
    var_dump(false && false);//false
    echo "<hr>";
    var_dump(false && true);//false

    //OPERADOR LOGICO OR
    var_dump(false || true);//true
    echo "<hr>";
    var_dump(false || false);//true
    echo "<hr>";
    var_dump(false || true);//true
    echo "<hr>";
    var_dump(false || false);//false
    echo "<hr>";

    //OPERADOR XOR
    var_dump(false xor true);//false
    echo "<hr>";
    var_dump(false xor false);//true
    echo "<hr>";
    var_dump(false xor true);//true
    echo "<hr>";
    var_dump(false xor false);//false
    echo "<hr>";

    //OPERADORES NOT O NEGACION
    var_dump(!true);//false
    echo "<hr>";
    var_dump(!false);//true
    echo "<hr>";

?>