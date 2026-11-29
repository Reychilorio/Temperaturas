# Sistema de Monitoreo de Temperatura IoT

Proyecto académico enfocado en la adquisición, almacenamiento y visualización de datos ambientales mediante tecnologías IoT.

El sistema utiliza un ESP32 conectado a un sensor DHT11 para obtener lecturas de temperatura y humedad, las cuales se almacenan en una base de datos MySQL y se pueden consultar desde una interfaz web.

## Características

- Lectura de temperatura y humedad mediante el sensor DHT11.
- Adquisición de datos utilizando un ESP32.
- Almacenamiento de mediciones en una base de datos MySQL.
- Consulta de registros desde una interfaz web.
- Visualización de datos mediante gráficas.

## Tecnologías utilizadas

- **Hardware:** ESP32 y sensor DHT11.
- **Base de datos:** MySQL.
- **Desarrollo web:** HTML, CSS y PHP.
- **Estilos:** Tailwind CSS.
- **Gráficas:** Chart.js.

## Funcionamiento

El ESP32 obtiene las mediciones del sensor DHT11 y las envía para su almacenamiento en MySQL. Posteriormente, la aplicación web permite consultar los registros y visualizar el comportamiento de las mediciones mediante gráficas.

## Autor

Reynaldo Daniel Leyva Angulo
