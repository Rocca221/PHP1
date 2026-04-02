<?php
$servicio_solicitado = "vacuna";
$especie_mascota = "gato";
$edad = 9; // En años


$precio_base = [
"consulta" => 3500,
"vacuna" => 5000,
"cirugia" => 25000,
"internacion" => 8000, // por día
"peluqueria" => 4000,
];
$factor_especie=[
"perro" => 1.0,
"gato" => 1.1,
"conejo" => 1.2,
"hamster" => 1.2,
"reptil" => 1.35,
"ave" => 1.35,
"cualquier otro" => 1.15    
];
if ($edad <= 1) {
    $descuento = 0.85; // 15% de descuento para mascotas senior
} else if ($edad > 8) {
    $descuento = 0.90; // sin descuento para mascotas adultas
}
// 4. Extraemos los valores específicos usando las claves
$precio = $precio_base[$servicio_solicitado];
$factor = $factor_especie[$especie_mascota];

// 5. Hacemos la matemática limpia
$precio_final = $precio * $factor * $descuento;

// 6. Mostramos el resultado usando "echo" (como en tus notas 😉)
echo "El precio final para el servicio de " . $servicio_solicitado . " para un " . $especie_mascota . " de " . $edad . " años es: $" . $precio_final;

foreach ($precio_base as $servicio => $precio) {
    
    // Hacemos la matemática para cada servicio individual
    $precio_final = $precio * $factor * $descuento;
    
    // Mostramos el resultado usando interpolación
    echo "El precio final para el servicio de <strong>$servicio</strong> es: \$$precio_final <br>";
}


//EJ 3




// Definimos la función que ya conocemos
function obtenerFactorEspecie(string $especie): float {
    return match (strtolower($especie)) {
       "perro" => 1.0,
       "gato" => 1.1,
       "conejo" => 1.2,
       "hamster" => 1.2,
       "reptil" => 1.35,
       "ave" => 1.35,
       "cualquier otro" => 1.15   
    };
}
function obtenerPrecioFinal(string $servicio, string $especie, int $edad): float {
    
    // Tabla de precios base (Array asociativo)
    $precios_base = [
        "consulta" => 3500.0,
        "vacuna" => 5000.0,
        "cirugia" => 25000.0,
        "internacion" => 8000.0,
        "peluqueria" => 4000.0,
    ];
    
    // Validamos que el servicio existas en nuestra lista
    if (!isset($precios_base[$servicio])) {
        return 0.0; // O podrías lanzar un error
    }

    $precio = $precios_base[$servicio];
    
    // LLAMAMOS a las funciones anteriores pasándole los parámetros que llegaron
    $factor = obtenerFactorEspecie($especie);
    $descuento = obtenerDescuentoEdad($edad);
    
    // Finalmente, calculamos el precio final
    return $precio * $factor * $descuento;
}

function obtenerDescuentoEdad(int $edad): float {
    if ($edad <= 1) {
        $descuento = 0.85; // 15% de descuento para cachorros
    } else if ($edad > 8) {
        $descuento = 0.90; // 10% de descuento para mascotas senior
    } else {
        $descuento = 1.0;  // Sin descuento para mascotas adultas
    }
    
    // ¡Súper importante! Devolvemos el resultado
    return $descuento; 
}

// Aquí es donde atrapamos lo que el usuario escribe en la web
$mensaje_resultado = "";

// Usamos el POST que tenías en tus notas
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $edad_ingresada = $_POST['input_edad']; // 'input_edad' viene del HTML
    
    if (!empty($edad_ingresada)) {
        $descuento = obtenerDescuentoEdad($edad_ingresada);
        $mensaje_resultado = "El descuento para una mascota de <b>$edad_ingresada</b> años es: <b>$descuento</b>";
    }
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $espec_ingresada = $_POST['input_especie']; // 'input_especie' viene del HTML
    
    if (!empty($espec_ingresada)) {
        $factor = obtenerFactorEspecie($espec_ingresada);
        $mensaje_resultado = "El factor para la especie <b>$espec_ingresada</b> es: <b>$factor</b>";
    }
}
?>
 <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Veterinaria en Localhost</title>
</head>
<body>

    <h2>Calculadora de Especie</h2>

    <form action="" method="POST">
        <label>Ingresa la edad:</label>
        
        <input type="text" name="input_edad" placeholder="Ej: 4, 5..." required>
        
        <button type="submit">Calcular</button>
    </form>

    <br>

    <?php if ($mensaje_resultado !== ""): ?>
        <div style="padding: 10px; background-color: #f0f0f0; width: fit-content;">
            <?php echo $mensaje_resultado; ?>
        </div>
    <?php endif; ?>

</body>
</html> 
 <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Veterinaria en Localhost</title>
</head>
<body>

    <h2>Calculadora de Especie</h2>

    <form action="" method="POST">
        <label>Ingresa la especie:</label>
        
        <input type="text" name="input_especie" placeholder="Ej: perro, gato..." required>
        
        <button type="submit">Calcular</button>
    </form>

    <br>

    <?php if ($mensaje_resultado !== ""): ?>
        <div style="padding: 10px; background-color: #f0f0f0; width: fit-content;">
            <?php echo $mensaje_resultado; ?>
        </div>
    <?php endif; ?>

</body>
</html> 
