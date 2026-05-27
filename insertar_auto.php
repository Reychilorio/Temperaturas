<?php

include("conexion.php");

// Lugares posibles (IDs reales de tu tabla lugares)
$lugares = [1,2,3,4,5]; // asegúrate que existan estos IDs

$lugar_id = $lugares[array_rand($lugares)];

$temperatura = rand(200, 400) / 10; // genera entre 20.0 y 40.0

$fecha = date("Y-m-d H:i:s");

$sql = "INSERT INTO temperaturas (lugares_id_lugares, fecha_hora, temperatura)
        VALUES ('$lugar_id', '$fecha', '$temperatura')";

if($conn->query($sql)){
    echo "Insertado correctamente";
}else{
    echo "Error: " . $conn->error;
}

?>