 <?php

$host = "localhost";
$user = "user23060323";
$pass = "root1234";
$db = "temperaturas056";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

?>