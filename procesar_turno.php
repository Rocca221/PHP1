<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// 15. Verificar que el método sea POST. Si no es POST: redirigir.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: turno.html");
    exit();
}

// Para cumplir el punto 19, necesitamos las funciones que creamos antes.
// Asumo que están guardadas en un archivo llamado 'funciones.php'.

// Archivo: funciones.php

function obtenerFactorEspecie(string $especie): float {
    return match (strtolower($especie)) {
        "perro"          => 1.0,
        "gato"           => 1.1,
        "conejo", "hamster" => 1.2,
        "reptil", "ave"  => 1.35,
        default          => 1.15  
    };
}

function obtenerDescuentoEdad(int $edad): float {
    if ($edad <= 1) {
        return 0.15; 
    } elseif ($edad > 8) {
        return 0.10; 
    } else {
        return 0.0;  
    }
}

function calcularPrecio(int $precioBase, string $especie, int $edad): float {
    $factor = obtenerFactorEspecie($especie);
    $porcentajeDescuento = obtenerDescuentoEdad($edad);
    
    $precioConRecargo = $precioBase * $factor;
    $precioFinal = $precioConRecargo * (1 - $porcentajeDescuento);
    
    return round($precioFinal, 2);
}

// Array de precios base (necesario para el punto 19)
$precios_base = [
    "consulta" => 3500,
    "vacuna" => 5000,
    "cirugia" => 25000,
    "internacion" => 8000,
    "peluqueria" => 4000,
];

// 16. Recibir y sanitizar todos los campos
$nombre_mascota = htmlspecialchars(trim($_POST['nombre_mascota'] ?? ''));
$especie        = htmlspecialchars(trim($_POST['especie'] ?? ''));
$edad           = isset($_POST['edad']) ? (int)$_POST['edad'] : null;
$peso           = isset($_POST['peso']) ? (float)$_POST['peso'] : null;
$duenio          = htmlspecialchars(trim($_POST['duenio'] ?? ''));
$email          = htmlspecialchars(trim($_POST['email'] ?? ''));
$servicio       = htmlspecialchars(trim($_POST['servicio'] ?? ''));
$mensaje        = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

$errores = [];

// 17. Validaciones
// Validar campos requeridos (excepto mensaje)
if (empty($nombre_mascota) || empty($especie) || empty($duenio) || empty($email) || empty($servicio)) {
    $errores[] = "Todos los campos requeridos deben estar completos.";
}

// Validar que edad y peso no vengan vacíos en el POST (ya que empty() diría que 0 está vacío)
if (!isset($_POST['edad']) || $_POST['edad'] === '') {
    $errores[] = "La edad es obligatoria.";
}
if (!isset($_POST['peso']) || $_POST['peso'] === '') {
    $errores[] = "El peso es obligatorio.";
}

// Validar Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del correo electrónico no es válido.";
}

// Validar Edad entre 0 y 30
if ($edad < 0 || $edad > 30) {
    $errores[] = "La edad debe estar comprendida entre 0 y 30 años.";
}

// Validar Peso mayor a 0
if ($peso <= 0) {
    $errores[] = "El peso debe ser mayor a 0.";
}

// Validar que el servicio exista en nuestra lista
if (!array_key_exists($servicio, $precios_base)) {
    $errores[] = "El servicio seleccionado no es válido.";
}

// 18. Si hay errores: mostrarlos y permitir corregir
if (!empty($errores)) {
    echo "<!DOCTYPE html><html lang='es'><head><meta charset='UTF-8'><title>Error en el Turno</title></head><body style='font-family: sans-serif; padding: 20px;'>";
    
    echo "<h2 style='color: red;'>Se encontraron los siguientes errores:</h2>";
    echo "<ul style='color: red;'>";
    foreach ($errores as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul>";
    
    echo "<hr>";
    echo "<h3>Datos ingresados para corregir:</h3>";
    echo "<ul>";
    echo "<li><b>Mascota:</b> $nombre_mascota</li>";
    echo "<li><b>Especie:</b> $especie</li>";
    echo "<li><b>Edad:</b> $edad años</li>";
    echo "<li><b>Peso:</b> $peso kg</li>";
    echo "<li><b>Dueño:</b> $duenio</li>";
    echo "<li><b>Email:</b> $email</li>";
    echo "<li><b>Servicio:</b> $servicio</li>";
    if (!empty($mensaje)) {
        echo "<li><b>Mensaje:</b> $mensaje</li>";
    }
    echo "</ul>";
    
    echo "<br><a href='javascript:history.back()'>← Volver al formulario para corregir</a>";
    echo "</body></html>";
    exit(); // Detenemos la ejecución aquí
}

// 19. Si todo está bien: mostrar el resumen del turno y calcular precio
$precio_base = $precios_base[$servicio];
$precio_final = calcularPrecio($precio_base, $especie, $edad);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Turno Confirmado - Veterinaria San Martín</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">

    <h2 style="color: green;">✔ ¡Turno registrado con éxito!</h2>
    <hr>
    
    <h3>Resumen del Turno</h3>
    <p><b>Dueño:</b> <?php echo $duenio; ?> (<?php echo $email; ?>)</p>
    <p><b>Mascota:</b> <?php echo $nombre_mascota; ?> (<?php echo ucfirst($especie); ?>, <?php echo $edad; ?> años, <?php echo $peso; ?> kg)</p>
    <p><b>Servicio:</b> <?php echo ucfirst($servicio); ?></p>
    
    <?php if (!empty($mensaje)): ?>
        <p><b>Nota/Mensaje:</b> <?php echo $mensaje; ?></p>
    <?php endif; ?>

    <hr>
    
    <h3>Detalle de Facturación</h3>
    <p>Precio base del servicio: $<?php echo $precio_base; ?></p>
    <p style="font-size: 1.2em;"><b>Precio final estimado: $<?php echo $precio_final; ?></b></p>
    
    <br>
    <a href="turno.html">Solicitar otro turno</a>

</body>
</html>