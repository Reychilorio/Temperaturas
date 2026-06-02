<?php
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    date_default_timezone_set('America/Mazatlan');

    $dsn = 'mysql:host=localhost;dbname=temperaturas056';
    $username = 'user23060323';
    $password = 'root1234';

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
    ];

    $ema = $_POST["cor"];
    $nom = $_POST["nom"];
    $pass = bin2hex(random_bytes(8)); // genera contraseña

    try {
        $pdo = new PDO($dsn, $username, $password, $options);

        // Verificar si ya existe el correo
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email=?");
        $stmt->execute([$ema]);

        if ($stmt->fetch()) {
            $error = "Ese correo ya está registrado";
        } else {

            $sql = "INSERT INTO usuarios (id, email, password, nombre) 
                    VALUES (NULL, :ema, :pass, :nom)";
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(':ema', $ema);
            $stmt->bindParam(':pass', $pass);
            $stmt->bindParam(':nom', $nom);

            if ($stmt->execute()) {
                $success = "Registro exitoso. Tu contraseña es: $pass";
            } else {
                $error = "Error al registrar";
            }
        }

    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.container {
    background: white;
    padding: 30px;
    border-radius: 15px;
    width: 300px;
    box-shadow: 0px 10px 25px rgba(0,0,0,0.2);
}

h2 {
    text-align: center;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
}

input[type="submit"] {
    background: #2a5298;
    color: white;
    border: none;
    cursor: pointer;
    transition: 0.3s;
}

input[type="submit"]:hover {
    background: #1e3c72;
}

.error {
    color: red;
    text-align: center;
}

.success {
    color: green;
    text-align: center;
}
</style>

</head>
<body>

<div class="container">
    <h2>Registro</h2>

    <!-- MENSAJES -->
    <?php if ($error): ?>
        <p class="error"><?php echo $error; ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p class="success"><?php echo $success; ?></p>
    <?php endif; ?>

    <!-- FORM -->
    <form method="post">
        <input type="email" name="cor" placeholder="Correo" required>
        <input type="text" name="nom" placeholder="Nombre" required>
        <input type="submit" value="Registrarse">
    </form>
</div>

</body>
</html>