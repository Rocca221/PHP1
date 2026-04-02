<?php

$nombre = "Panchito"; // nombre de la mascota
$especie = "perro canecorso"; // perro, gato, conejo, etc.
$edad = 10; // años
$peso = 18.5; // kg
$vacunado = true; // true o false
$duenio = "Santi Rocca"; // nombre del dueño 

var_dump($nombre);
var_dump($especie); 
var_dump($edad);
var_dump($peso);
var_dump($vacunado);
var_dump($duenio);

echo "PESO en gm: " . ($peso * 1000);
echo "edad en meses: " . ($edad * 12);
ternario: $etapa = ($edad >= 7) ? "Senior" : "Adulto";

echo "
----------------------------------
       FICHA DE LA MASCOTA       
----------------------------------
* Nombre:  $nombre
* Especie: $especie
* Edad:    $edad años
* Peso:   $peso
* Vacunado: " . ($vacunado ? "Sí" : "No") . "
----------------------------------
";
?>