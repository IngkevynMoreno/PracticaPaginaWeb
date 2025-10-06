<?php  

class conexion{

   static public function conectar(){

    $conn= new PDO("mysql:host=localhost;dbname=practica","root" ,"");

    $conn->exec("set names utf8");

    return $conn;  

}
}

