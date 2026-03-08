<?php

function factorial($n) {
    // Validación: debe ser un número entero y no negativo
    if (!is_int($n) || $n < 0) {
        throw new InvalidArgumentException("El factorial solo está definido para números enteros no negativos.");
    }

    // Caso base: 0! = 1 y 1! = 1
    if ($n <= 1) {
        return 1;
    }

    // Caso recursivo
    return $n * factorial($n - 1);
}


try {
    echo factorial(5); 
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>