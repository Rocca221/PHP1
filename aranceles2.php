<?php

// ============================================================================
// PARTE 1: DEFINICIÓN DE LAS FUNCIONES REUTILIZABLES
// ============================================================================

/**
 * 10. Obtiene el factor de recargo según la especie.
 */
function obtenerFactorEspecie(string $especie): float {
    // Usamos match y strtolower para evitar problemas con mayúsculas/minúsculas
    return match (strtolower($especie)) {
        "perro"          => 1.0,
        "gato"           => 1.1,
        "conejo", "hamster" => 1.2, // Podemos agrupar los que tienen el mismo valor
        "reptil", "ave"  => 1.35,
        default          => 1.15  // El "default" cubre "cualquier otro"
    };
}

/**
 * 11. Obtiene el porcentaje de descuento según la edad.
 * La consigna pide retornar el porcentaje (0.15, 0 o 0.10).
 */
function obtenerDescuentoEdad(int $edad): float {
    if ($edad <= 1) {
        return 0.15; // 15% de descuento para cachorros
    } elseif ($edad > 8) {
        return 0.10; // 10% de descuento para adultos mayores
    } else {
        return 0.0;  // Sin descuento para adultos jóvenes
    }
}

/**
 * 12. Calcula el precio final redondeado a 2 decimales.
 */
function calcularPrecio(int $precioBase, string $especie, int $edad): float {
    $factor = obtenerFactorEspecie($especie);
    $porcentajeDescuento = obtenerDescuentoEdad($edad);
    
    // Aplicamos el factor de recargo
    $precioConRecargo = $precioBase * $factor;
    
    // Aplicamos el descuento sobre el precio ya recargado
    $precioFinal = $precioConRecargo * (1 - $porcentajeDescuento);
    
    // Retornamos redondeado a 2 decimales
    return round($precioFinal, 2);
}

/**
 * 13. Genera el HTML de la ficha completa de la mascota.
 * Retorna solo el string, no usa echo adentro.
 */
function generarFicha(string $nombre, string $especie, int $edad, float $peso, bool $vacunado): string {
    $estadoVacunacion = $vacunado ? "Sí" : "No";
    
    $html = "<table border='1' style='border-collapse: collapse; width: 300px; text-align: left; font-family: sans-serif; margin-bottom: 20px;'>";
    $html .= "<tr style='background-color: #f2f2f2;'><th colspan='2' style='padding: 8px; text-align: center;'>Ficha de la Mascota</th></tr>";
    $html .= "<tr><td style='padding: 8px;'><b>Nombre:</b></td><td style='padding: 8px;'>$nombre</td></tr>";
    $html .= "<tr><td style='padding: 8px;'><b>Especie:</b></td><td style='padding: 8px;'>".ucfirst($especie)."</td></tr>";
    $html .= "<tr><td style='padding: 8px;'><b>Edad:</b></td><td style='padding: 8px;'>$edad años</td></tr>";
    $html .= "<tr><td style='padding: 8px;'><b>Peso:</b></td><td style='padding: 8px;'>$peso kg</td></tr>";
    $html .= "<tr><td style='padding: 8px;'><b>Vacunado:</b></td><td style='padding: 8px;'>$estadoVacunacion</td></tr>";
    $html .= "</table>";
    
    return $html;
}


// ============================================================================
// 14. PRUEBAS CON AL MENOS 3 MASCOTAS DISTINTAS
// ============================================================================

echo "<h2>Pruebas de la función calcularPrecio():</h2>";

// Prueba 1 (Ejemplo de la consigna)
$precio1 = calcularPrecio(3500, "gato", 2);
echo "Gato de 2 años (Base $3500): <b>$$precio1</b><br>"; 
// Debería dar 3850 (3500 * 1.1 = 3850 | sin desc.)

// Prueba 2 (Ejemplo de la consigna)
$precio2 = calcularPrecio(3500, "reptil", 10);
echo "Reptil de 10 años (Base $3500): <b>$$precio2</b><br>"; 
// Debería dar 4252.5 (3500 * 1.35 = 4725 | 4725 - 10% = 4252.5)

// Prueba 3 (Perro cachorro)
$precio3 = calcularPrecio(5000, "perro", 1);
echo "Perro de 1 año (Base $5000): <b>$$precio3</b><br><br>"; 
// Debería dar 4250 (5000 * 1.0 = 5000 | 5000 - 15% = 4250)


echo "<h2>Pruebas de la función generarFicha():</h2>";

// Mascota 1
echo generarFicha("Mishi", "gato", 2, 4.2, true);

// Mascota 2
echo generarFicha("Rex", "perro", 9, 25.4, true);

// Mascota 3
echo generarFicha("Panchito", "loro", 1, 0.3, false);
?>
