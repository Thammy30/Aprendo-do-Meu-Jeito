<?php

$hostname = "localhost";  
$username = "root";      
$password = "";          
$database = "aprendo_db"; 

$mysqli = new mysqli($hostname, $username, $password, $database);

if ($mysqli->connect_error) {
    die("Falha na conexão com o banco de dados: " . $mysqli->connect_error);
}

$mysqli->set_charset("utf8mb4");
?>
