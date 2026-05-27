<?php

header('Content-Type: application/json');

include("conexion.php");

$sql = "
SELECT 
lugares.nombre,
temperaturas.fecha_hora,
temperaturas.temperatura
FROM temperaturas
LEFT JOIN lugares 
ON temperaturas.lugares_id_lugares = lugares.id_lugares
ORDER BY temperaturas.fecha_hora DESC
";

$result = $conn->query($sql);

$datos = [];

while($row = $result->fetch_assoc()){
    $datos[] = $row;
}


echo json_encode($datos);

?>