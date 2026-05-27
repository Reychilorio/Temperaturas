<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Temperaturas por Lugar</title>

<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-gray-100">

<div class="max-w-7xl mx-auto mt-10">

<h1 class="text-3xl font-bold text-center mb-6">
Temperaturas por Lugar
</h1>

<div class="flex gap-4 mb-6 justify-center">
    <button onclick="iniciarInsercion()" 
        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded shadow">
        Iniciar Inserción Automática
    </button>

    <button onclick="detenerInsercion()" 
        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow">
        Detener Inserción
    </button>
</div>

<div class="grid grid-cols-2 gap-6">

<div class="bg-white p-4 rounded shadow overflow-auto">

<h2 class="text-xl font-semibold mb-3">Registros</h2>

<table class="w-full border border-gray-300">

<thead class="bg-gray-200">
<tr>
<th class="border p-2">Lugar</th>
<th class="border p-2">Fecha / Hora</th>
<th class="border p-2">Temperatura °C</th>
</tr>
</thead>

<tbody id="tablaDatos">
</tbody>

</table>

</div>

<div class="bg-white p-4 rounded shadow">

<h2 class="text-xl font-semibold mb-3 text-center">
Gráfica
</h2>

<canvas id="grafica"></canvas>

</div>

</div>
</div>

<script>

let grafica = null;
let intervaloInsertar = null;

async function cargarDatos(){

    try {

        let res = await fetch("datos.php?nocache=" + new Date().getTime());
        let datos = await res.json();

        let labels = [];
        let temps = [];

        let tabla = document.getElementById("tablaDatos");
        tabla.innerHTML = "";

        datos.forEach(d => {

            labels.push(d.nombre + " " + d.fecha_hora);
            temps.push(d.temperatura);

            let fila = `
            <tr>
            <td class="border p-2">${d.nombre ?? ''}</td>
            <td class="border p-2">${d.fecha_hora ?? ''}</td>
            <td class="border p-2 text-center">${d.temperatura ?? ''}</td>
            </tr>
            `;

            tabla.innerHTML += fila;

        });

        if(!grafica){

            const ctx = document.getElementById("grafica").getContext("2d");

            grafica = new Chart(ctx, {
                type: "line",
                data: {
                    labels: labels,
                    datasets: [{
                        label: "Temperatura °C",
                        data: temps,
                        borderWidth: 2,
                        fill: false
                    }]
                },
                options: {
                    responsive: true
                }
            });

        } else {

            grafica.data.labels = labels;
            grafica.data.datasets[0].data = temps;
            grafica.update();

        }

    } catch(error) {
        console.error("Error al actualizar:", error);
    }

}

function iniciarInsercion() {

    if (!intervaloInsertar) {

        intervaloInsertar = setInterval(() => {
            fetch("insertar_auto.php");
        }, 10000);

    }
}

function detenerInsercion() {

    if (intervaloInsertar) {

        clearInterval(intervaloInsertar);
        intervaloInsertar = null;

    }
}

document.addEventListener("DOMContentLoaded", function(){

    cargarDatos();
    setInterval(cargarDatos, 10000);

});

</script>

</body>
</html>