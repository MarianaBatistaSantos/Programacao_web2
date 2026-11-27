<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "financas"; 
 
$conn = new mysqli($servername, $username, $password, $dbname);

if (!$conn) {
  die("Falha de conexão: " . mysqli_connect_error());
}
echo "Conexão bem sucedida!";
?>