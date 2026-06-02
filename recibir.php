<?php
date_default_timezone_set('America/Mazatlan');

$dsn = 'mysql:host=localhost;dbname=temperaturas056';
$username = 'user23060323';
$password = 'root1234';

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
];

// DATOS
$ubi = $_POST["ubicacion"];
$tem = $_POST["temperatura"];
$fecha = date("Y-m-d H:i:s");
$usu = $_POST["usuario"];
$pas = $_POST["password"];

try {
    $pdo = new PDO($dsn, $username, $password, $options);

    $existeLugar = 0;

    $stat = $pdo->prepare("SELECT id_lugares FROM lugares WHERE id_lugares = ?");
    $stat->execute([$ubi]);

    if ($stat->fetch()) {
        $existeLugar = 1;
    }

    if ($existeLugar == 0) {
        echo "ESE LUGAR NO EXISTE EN LA BASE DE DATOS";
        exit;
    }

    // 🔹 VALIDAR USUARIO
    $stat = $pdo->prepare("SELECT nombre FROM usuarios WHERE email = ? AND password = ?");
    $stat->execute([$usu, $pas]);

    if ($stat->fetch()) {

        // 🔹 INSERT CORREGIDO
        $sql = "INSERT INTO temperaturas (fecha_hora, temperatura, lugares_id_lugares) 
                VALUES (:fecha, :temperatura, :ubicacion)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':temperatura', $tem);
        $stmt->bindParam(':ubicacion', $ubi);

        if ($stmt->execute()) {
            echo "Registro creado exitosamente";
        } else {
            echo "Error al insertar";
        }

    } else {
        echo "USUARIO O PASSWORD INCORRECTOS";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>