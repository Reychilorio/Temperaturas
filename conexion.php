 <?php

$host = "localhost";
$user = "root";
$pass = "root1234";
$db = "temperaturas";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

?>