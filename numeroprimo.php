<?php
function esPrimo($n) {
    // Los números menores o iguales a 1 no son primos
    if ($n <= 1) {
        return false;
    }
    // El 2 es el único número primo par
    if ($n == 2) {
        return true;
    }   
    // Si es par y no es 2, no es primo
    if ($n % 2 == 0) {
        return false;
    }
    
    // Verificar divisores impares desde 3 hasta la raíz cuadrada de n
    for ($i = 3; $i <= sqrt($n); $i += 2) {
        if ($n % $i == 0) {
            return false;
        }
    }   
    return true;
}
// Ejemplo de uso
$numeros = [91, 3, 4, 17, 25, 29, 1, 0, -5];

echo "Evaluación de números primos:\n";
foreach ($numeros as $num) {
    if (esPrimo($num)) {
        echo "$num es primo.\n";
    } else {
        echo "$num NO es primo.\n";
    }
}

?>