<?php

date_default_timezone_set('America/Mazatlan');

$dsn = 'mysql:host=localhost;dbname=temperaturas056';
$username = 'user23060323';
$password = 'root1234';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
];
    $ema= $_POST["cor"];
    $nom= $_POST["nom"];
    $pass=bin2hex(random_bytes(16));
try {
    $pdo = new PDO($dsn, $username, $password, $options);
    $stmt= $pdo->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->execute([$cor]);
    while($row = $stmt ->fetch()){
        echo "correo ya existe a nombre de: ".$row['nombre'];
        exit;
    }
    $sql = "INSERT INTO usuarios (id, email, password, nombre) VALUES (Null,  :ema, :pass, :nom)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':ema', $ema);
    $stmt->bindParam(':pass', $pass);
    $stmt->bindParam(':nom', $nom);

    
    
    if ($stmt->execute()) {
        
        $stat = $pdo->query("SELECT password FROM usuarios WHERE email = '$ema'");
        while($row = $stat->fetch()){
            echo "Correo registrado, tu contraseña es: " . $row["password"] . '<br>';
            exit;
        }
    } else {
        echo "Error al crear el registro";
    }

    

} catch (PDOException $e) {
    echo "Error de conexión o consulta: " . $e->getMessage();
}
?>